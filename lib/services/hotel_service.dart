import 'dart:convert';
import 'package:http/http.dart' as http;

class HotelService {
  static const String phpApiUrl = 'http://your-php-api-url/api'; // À remplacer par votre URL

  // Obtenir la liste des hôtels
  Future<List<Map<String, dynamic>>> getHotels({
    String? city,
    double? minPrice,
    double? maxPrice,
    double? minRating,
    List<String>? amenities,
  }) async {
    try {
      final response = await http.get(Uri.parse('$phpApiUrl/hotels'));

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        if (data['success']) {
          final hotels = (data['hotels'] as List)
              .map((hotel) => {
                'id': hotel['id'],
                'name': hotel['name'],
                'city': hotel['city'],
                'price': hotel['price'],
                'rating': hotel['rating'],
                'amenities': hotel['amenities'],
              })
              .toList();

          // Filtrer par ville si spécifié
          if (city != null && city != 'Toutes les villes') {
            hotels.removeWhere((hotel) => hotel['city'] != city);
          }

          // Filtrer par note si spécifié
          if (minRating != null) {
            hotels.removeWhere((hotel) => hotel['rating'] < minRating);
          }

          // Filtrer par prix si spécifié
          if (minPrice != null || maxPrice != null) {
            hotels.removeWhere((hotel) {
              final price = hotel['price'] as num;
              if (minPrice != null && price < minPrice) return true;
              if (maxPrice != null && price > maxPrice) return true;
              return false;
            });
          }

          // Filtrer par équipements si spécifié
          if (amenities != null && amenities.isNotEmpty) {
            hotels.removeWhere((hotel) {
              final hotelAmenities = List<String>.from(hotel['amenities'] ?? []);
              return !amenities.every((amenity) => hotelAmenities.contains(amenity));
            });
          }

          return hotels;
        }
      }
      throw Exception('Failed to get hotels');
    } catch (e) {
      print('Error getting hotels: $e');
      throw Exception('Failed to get hotels');
    }
  }

  // Obtenir les détails d'un hôtel
  Future<Map<String, dynamic>> getHotelDetails(String hotelId) async {
    try {
      final response = await http.get(Uri.parse('$phpApiUrl/hotels/$hotelId'));

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        if (data['success']) {
          final hotel = {
            'id': data['hotel']['id'],
            'name': data['hotel']['name'],
            'city': data['hotel']['city'],
            'price': data['hotel']['price'],
            'rating': data['hotel']['rating'],
            'amenities': data['hotel']['amenities'],
            'availability': data['hotel']['availability'],
            'currentPrice': data['hotel']['currentPrice'],
          };

          // Obtenir les avis
          final reviewsResponse = await http.get(Uri.parse('$phpApiUrl/hotels/$hotelId/reviews'));
          if (reviewsResponse.statusCode == 200) {
            final reviewsData = jsonDecode(reviewsResponse.body);
            if (reviewsData['success']) {
              hotel['reviews'] = (reviewsData['reviews'] as List)
                  .map((review) => {
                    'id': review['id'],
                    'userId': review['userId'],
                    'userName': review['userName'],
                    'rating': review['rating'],
                    'comment': review['comment'],
                  })
                  .toList();
            }
          }

          return hotel;
        }
      }
      throw Exception('Failed to get hotel details');
    } catch (e) {
      print('Error getting hotel details: $e');
      throw Exception('Failed to get hotel details');
    }
  }

  // Ajouter un avis
  Future<void> addReview({
    required String hotelId,
    required String userId,
    required String userName,
    required double rating,
    required String comment,
  }) async {
    try {
      final response = await http.post(
        Uri.parse('$phpApiUrl/hotels/$hotelId/reviews'),
        headers: {'Content-Type': 'application/json'},
        body: jsonEncode({
          'userId': userId,
          'userName': userName,
          'rating': rating,
          'comment': comment,
        }),
      );

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        if (data['success']) {
          // Mettre à jour la note moyenne de l'hôtel
          final reviewsResponse = await http.get(Uri.parse('$phpApiUrl/hotels/$hotelId/reviews'));
          if (reviewsResponse.statusCode == 200) {
            final reviewsData = jsonDecode(reviewsResponse.body);
            if (reviewsData['success']) {
              final totalRating = (reviewsData['reviews'] as List)
                  .fold<double>(0, (sum, review) => sum + (review['rating'] as num).toDouble());
              final averageRating = totalRating / (reviewsData['reviews'] as List).length;

              await http.put(
                Uri.parse('$phpApiUrl/hotels/$hotelId'),
                headers: {'Content-Type': 'application/json'},
                body: jsonEncode({
                  'rating': averageRating,
                  'numberOfReviews': (reviewsData['reviews'] as List).length,
                }),
              );
            }
          }
        }
      }
    } catch (e) {
      print('Error adding review: $e');
      throw Exception('Failed to add review');
    }
  }

  // Rechercher des hôtels
  Future<List<Map<String, dynamic>>> searchHotels(String query) async {
    try {
      final response = await http.get(Uri.parse('$phpApiUrl/hotels/search?q=${Uri.encodeComponent(query)}'));

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        if (data['success']) {
          return (data['hotels'] as List)
              .map((hotel) => {
                'id': hotel['id'],
                'name': hotel['name'],
                'city': hotel['city'],
                'price': hotel['price'],
                'rating': hotel['rating'],
                'amenities': hotel['amenities'],
              })
              .toList();
        }
      }
      throw Exception('Failed to search hotels');
    } catch (e) {
      print('Error searching hotels: $e');
      throw Exception('Failed to search hotels');
    }
  }

  // Supprimer un hôtel
  Future<bool> deleteHotel(String hotelId) async {
    try {
      final response = await http.delete(Uri.parse('$phpApiUrl/hotels/$hotelId'));

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        return data['success'] ?? false;
      }
      return false;
    } catch (e) {
      print('Error deleting hotel: $e');
      return false;
    }
  }
}

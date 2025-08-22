import 'dart:convert';
import 'package:http/http.dart' as http;

class SearchService {
  static const String baseUrl = 'http://localhost/hotel_booking_app/backend';

  Future<Map<String, dynamic>> searchHotels({
    String? query,
    double? minPrice,
    double? maxPrice,
    double? rating,
    String? city,
  }) async {
    try {
      final queryParams = <String, String>{};
      if (query != null && query.isNotEmpty) queryParams['q'] = query;
      if (minPrice != null) queryParams['min_price'] = minPrice.toString();
      if (maxPrice != null) queryParams['max_price'] = maxPrice.toString();
      if (rating != null) queryParams['rating'] = rating.toString();
      if (city != null) queryParams['city'] = city;

      final uri = Uri.parse('$baseUrl/search.php').replace(queryParameters: queryParams);
      final response = await http.get(uri);

      if (response.statusCode == 200) {
        return json.decode(response.body);
      } else {
        throw Exception('Erreur lors de la recherche');
      }
    } catch (e) {
      throw Exception('Erreur de connexion: $e');
    }
  }

  Future<List<String>> getCities() async {
    try {
      final response = await http.get(Uri.parse('$baseUrl/cities.php'));
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        return List<String>.from(data['cities']);
      } else {
        throw Exception('Erreur lors de la récupération des villes');
      }
    } catch (e) {
      throw Exception('Erreur de connexion: $e');
    }
  }

  Future<List<String>> getAmenities() async {
    try {
      final response = await http.get(Uri.parse('$baseUrl/amenities.php'));
      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        return List<String>.from(data['amenities']);
      } else {
        throw Exception('Erreur lors de la récupération des équipements');
      }
    } catch (e) {
      throw Exception('Erreur de connexion: $e');
    }
  }
}

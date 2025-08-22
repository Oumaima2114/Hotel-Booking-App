import 'dart:convert';
import 'package:http/http.dart' as http;
import '../models/hotel.dart';

class HotelApiService {
  static const String _baseUrl = 'https://hotels4.p.rapidapi.com';
  static const String _apiKey = ''; // Vous devrez ajouter votre clé API ici
  
  Future<List<Hotel>> searchHotels(String query) async {
    try {
      final response = await http.get(
        Uri.parse('$_baseUrl/locations/v2/search?query=$query'),
        headers: {
          'X-RapidAPI-Key': _apiKey,
          'X-RapidAPI-Host': 'hotels4.p.rapidapi.com'
        },
      );

      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        final suggestions = data['suggestions'] as List;
        final hotels = suggestions
            .where((suggestion) => suggestion['group'] == 'HOTEL_GROUP')
            .expand((suggestion) => suggestion['entities'] as List)
            .map((entity) => Hotel(
                  id: entity['destinationId'],
                  name: entity['name'],
                  address: entity['caption'] ?? '',
                  price: 0, // Le prix n'est pas disponible dans cette API
                  rating: 0, // La note n'est pas disponible dans cette API
                  imageUrl: 'https://via.placeholder.com/150', // Image par défaut
                ))
            .toList();
        
        return hotels;
      } else {
        throw Exception('Erreur lors de la recherche d\'hôtels');
      }
    } catch (e) {
      // En cas d'erreur, retourner des données de test
      return [
        Hotel(
          id: '1',
          name: 'Hôtel Royal',
          address: 'Paris, France',
          price: 150,
          rating: 4.5,
          imageUrl: 'https://via.placeholder.com/150',
        ),
        Hotel(
          id: '2',
          name: 'Grand Hôtel',
          address: 'Lyon, France',
          price: 120,
          rating: 4.2,
          imageUrl: 'https://via.placeholder.com/150',
        ),
        // Ajoutez d'autres hôtels de test ici
      ];
    }
  }
}

import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences.dart';

class ApiService {
  static const String baseUrl = 'http://localhost/hotel_booking_app/backend';
  
  // Authentication
  Future<Map<String, dynamic>> login(String email, String password) async {
    final response = await http.post(
      Uri.parse('$baseUrl/auth.php'),
      body: jsonEncode({
        'action': 'login',
        'email': email,
        'password': password,
      }),
      headers: {'Content-Type': 'application/json'},
    );

    return jsonDecode(response.body);
  }

  Future<Map<String, dynamic>> register(String email, String password) async {
    final response = await http.post(
      Uri.parse('$baseUrl/auth.php'),
      body: jsonEncode({
        'action': 'register',
        'email': email,
        'password': password,
      }),
      headers: {'Content-Type': 'application/json'},
    );

    return jsonDecode(response.body);
  }

  // Hotels
  Future<List<dynamic>> getAllHotels() async {
    final response = await http.get(Uri.parse('$baseUrl/hotels.php'));
    final data = jsonDecode(response.body);
    return data['hotels'];
  }

  Future<Map<String, dynamic>> getHotelById(int id) async {
    final response = await http.get(Uri.parse('$baseUrl/hotels.php?id=$id'));
    return jsonDecode(response.body);
  }
}

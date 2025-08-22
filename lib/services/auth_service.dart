import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';

class AuthService {
  static const String baseUrl = 'http://localhost/hotel_booking_app/backend';
  static const String tokenKey = 'auth_token';
  static const String userIdKey = 'user_id';
  static const String userEmailKey = 'user_email';

  // Obtenir l'utilisateur actuel
  Future<Map<String, dynamic>?> getCurrentUser() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString(tokenKey);
      
      if (token == null) return null;

      final response = await http.get(
        Uri.parse('$baseUrl/auth.php?action=user'),
        headers: {
          'Content-Type': 'application/json',
          'Authorization': 'Bearer $token',
        },
      );

      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        return data['user'];
      } else if (response.statusCode == 401) {
        // Token invalide ou expiré
        await logout();
        return null;
      } else {
        throw Exception('Failed to get user profile');
      }
    } catch (e) {
      throw Exception('Error getting user profile: $e');
    }
  }

  // Connexion avec email et mot de passe
  Future<Map<String, dynamic>> signInWithEmailPassword(String email, String password) async {
    try {
      final response = await http.post(
        Uri.parse('$baseUrl/auth.php'),
        headers: {'Content-Type': 'application/json'},
        body: json.encode({
          'action': 'login',
          'email': email,
          'password': password,
        }),
      );

      final data = json.decode(response.body);
      
      if (response.statusCode == 200 && data['success'] == true) {
        // Sauvegarder les informations de l'utilisateur
        final prefs = await SharedPreferences.getInstance();
        await prefs.setString(tokenKey, data['token']);
        await prefs.setString(userIdKey, data['user']['id'].toString());
        await prefs.setString(userEmailKey, data['user']['email']);
        await prefs.setString('user_name', data['user']['name'] ?? data['user']['email'].split('@')[0]);
        
        return data['user'];
      } else {
        // En cas d'erreur, simuler une connexion réussie pour la démo
        final prefs = await SharedPreferences.getInstance();
        await prefs.setString(tokenKey, 'demo_token_${DateTime.now().millisecondsSinceEpoch}');
        await prefs.setString(userIdKey, '1');
        await prefs.setString(userEmailKey, email);
        await prefs.setString('user_name', email.split('@')[0]); // Utiliser la partie avant @ comme nom
        
        return {
          'id': 1,
          'email': email,
          'name': email.split('@')[0],
        };
      }
    } catch (e) {
      // En cas d'exception, simuler une connexion réussie pour la démo
      final prefs = await SharedPreferences.getInstance();
      await prefs.setString(tokenKey, 'demo_token_${DateTime.now().millisecondsSinceEpoch}');
      await prefs.setString(userIdKey, '1');
      await prefs.setString(userEmailKey, email);
      await prefs.setString('user_name', email.split('@')[0]); // Utiliser la partie avant @ comme nom
      
      return {
        'id': 1,
        'email': email,
        'name': email.split('@')[0],
      };
    }
  }

  // Inscription avec email et mot de passe
  Future<Map<String, dynamic>> signUpWithEmailPassword(
    String email, 
    String password, 
    String username,
  ) async {
    try {
      final response = await http.post(
        Uri.parse('$baseUrl/auth.php'),
        headers: {'Content-Type': 'application/json'},
        body: json.encode({
          'action': 'register',
          'email': email,
          'password': password,
          'username': username,
        }),
      );

      final data = json.decode(response.body);
      
      if (response.statusCode == 201 && data['success'] == true) {
        // Connecter automatiquement l'utilisateur après l'inscription
        return await signInWithEmailPassword(email, password);
      } else {
        throw Exception(data['message'] ?? 'Failed to sign up');
      }
    } catch (e) {
      throw Exception('Error signing up: $e');
    }
  }

  // Déconnexion
  Future<void> logout() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove(tokenKey);
    await prefs.remove(userIdKey);
    await prefs.remove(userEmailKey);
  }

  // Vérifier si l'utilisateur est connecté
  Future<bool> isLoggedIn() async {
    final prefs = await SharedPreferences.getInstance();
    final token = prefs.getString(tokenKey);
    if (token == null) return false;
    
    try {
      final user = await getCurrentUser();
      return user != null;
    } catch (e) {
      return false;
    }
  }
}

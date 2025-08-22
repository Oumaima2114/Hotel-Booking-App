import '../models/hotel.dart';

class MockData {
  static final List<Hotel> hotels = [
    Hotel(
      id: '1',
      name: 'Grand Hotel Luxury',
      image: 'https://images.unsplash.com/photo-1566073771259-6a8506099945',
      price: 299.99,
      location: 'Paris, France',
      rating: 4.8,
      description: 'Experience luxury in the heart of Paris with stunning Eiffel Tower views.',
    ),
    Hotel(
      id: '2',
      name: 'Seaside Resort & Spa',
      image: 'https://images.unsplash.com/photo-1582719508461-905c673771fd',
      price: 199.99,
      location: 'Cannes, France',
      rating: 4.5,
      description: 'Beachfront resort with private beach access and world-class spa facilities.',
    ),
    Hotel(
      id: '3',
      name: 'Mountain View Lodge',
      image: 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4',
      price: 149.99,
      location: 'Chamonix, France',
      rating: 4.6,
      description: 'Cozy mountain retreat with breathtaking Alpine views and ski-in/ski-out access.',
    ),
    Hotel(
      id: '4',
      name: 'City Center Boutique',
      image: 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa',
      price: 179.99,
      location: 'Lyon, France',
      rating: 4.4,
      description: 'Stylish boutique hotel in the historic district of Lyon.',
    ),
    Hotel(
      id: '5',
      name: 'Château & Spa Retreat',
      image: 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb',
      price: 399.99,
      location: 'Loire Valley, France',
      rating: 4.9,
      description: 'Historic château hotel with luxury spa and wine tasting experiences.',
    ),
  ];

  static List<Hotel> searchHotels(String query) {
    query = query.toLowerCase();
    return hotels.where((hotel) {
      return hotel.name.toLowerCase().contains(query) ||
          hotel.location.toLowerCase().contains(query) ||
          hotel.description.toLowerCase().contains(query);
    }).toList();
  }

  static Hotel? getHotelById(String id) {
    try {
      return hotels.firstWhere((hotel) => hotel.id == id);
    } catch (e) {
      return null;
    }
  }
}

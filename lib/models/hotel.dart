class Hotel {
  final String id;
  final String name;
  final String image;
  final double price;
  final String location;
  final double rating;
  final String description;

  Hotel({
    required this.id,
    required this.name,
    required this.image,
    required this.price,
    required this.location,
    required this.rating,
    required this.description,
  });

  factory Hotel.fromJson(Map<String, dynamic> json) {
    return Hotel(
      id: json['id'] as String,
      name: json['name'] as String,
      image: json['image'] as String,
      price: (json['price'] as num).toDouble(),
      location: json['location'] as String,
      rating: (json['rating'] as num).toDouble(),
      description: json['description'] as String,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      'image': image,
      'price': price,
      'location': location,
      'rating': rating,
      'description': description,
    };
  }
}

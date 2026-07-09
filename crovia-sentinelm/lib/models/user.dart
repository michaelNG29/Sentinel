import 'package:crovia_sentinel/core/utils/json.dart';

class User {
  const User({
    required this.id,
    required this.firstName,
    required this.lastName,
    required this.email,
    required this.phone,
    required this.status,
  });

  final int id;
  final String firstName;
  final String lastName;
  final String email;
  final String phone;
  final String status;

  String get fullName => '$firstName $lastName'.trim();

  factory User.fromJson(JsonMap json) {
    return User(
      id: int.tryParse('${json['id'] ?? 0}') ?? 0,
      firstName: '${json['first_name'] ?? ''}',
      lastName: '${json['last_name'] ?? ''}',
      email: '${json['email'] ?? ''}',
      phone: '${json['phone'] ?? ''}',
      status: '${json['status'] ?? 'active'}',
    );
  }
}

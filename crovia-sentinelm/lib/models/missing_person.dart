import 'package:crovia_sentinel/core/utils/json.dart';

class MissingPerson {
  const MissingPerson({
    required this.id,
    required this.firstName,
    required this.lastName,
    required this.status,
    this.age,
    this.lastSeenLocation,
    this.createdAt,
  });

  final int id;
  final String firstName;
  final String lastName;
  final String status;
  final String? age;
  final String? lastSeenLocation;
  final DateTime? createdAt;

  String get fullName => '$firstName $lastName'.trim();

  factory MissingPerson.fromJson(JsonMap json) {
    return MissingPerson(
      id: int.tryParse('${json['id'] ?? 0}') ?? 0,
      firstName: '${json['first_name'] ?? ''}',
      lastName: '${json['last_name'] ?? ''}',
      status: '${json['status'] ?? 'missing'}',
      age: json['age']?.toString(),
      lastSeenLocation: json['last_seen_location']?.toString(),
      createdAt: DateTime.tryParse('${json['created_at'] ?? ''}'),
    );
  }
}

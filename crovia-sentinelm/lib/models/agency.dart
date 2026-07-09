import 'package:crovia_sentinel/core/utils/json.dart';

class Agency {
  const Agency({
    required this.id,
    required this.name,
    required this.type,
    this.phone,
    this.email,
    this.address,
    this.status,
  });

  final int id;
  final String name;
  final String type;
  final String? phone;
  final String? email;
  final String? address;
  final String? status;

  factory Agency.fromJson(JsonMap json) {
    return Agency(
      id: int.tryParse('${json['id'] ?? 0}') ?? 0,
      name: '${json['name'] ?? 'Agence'}',
      type: '${json['type'] ?? ''}',
      phone: json['phone']?.toString(),
      email: json['email']?.toString(),
      address: asJsonMap(json['location'])['address']?.toString() ??
          json['address']?.toString(),
      status: json['status']?.toString(),
    );
  }
}

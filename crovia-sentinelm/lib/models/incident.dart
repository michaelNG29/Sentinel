import 'package:crovia_sentinel/core/utils/json.dart';

class Incident {
  const Incident({
    required this.id,
    required this.title,
    required this.description,
    required this.status,
    required this.severity,
    this.reference,
    this.categoryName,
    this.typeName,
    this.address,
    this.agencyName,
    this.latitude,
    this.longitude,
    this.createdAt,
  });

  final int id;
  final String title;
  final String description;
  final String status;
  final String severity;
  final String? reference;
  final String? categoryName;
  final String? typeName;
  final String? address;
  final String? agencyName;
  final double? latitude;
  final double? longitude;
  final DateTime? createdAt;

  factory Incident.fromJson(JsonMap json) {
    return Incident(
      id: int.tryParse('${json['id'] ?? 0}') ?? 0,
      title: '${json['title'] ?? 'Incident'}',
      description: '${json['description'] ?? ''}',
      status: '${json['status'] ?? 'pending'}',
      severity: '${json['severity'] ?? 'medium'}',
      reference: json['uuid']?.toString(),
      categoryName: asJsonMap(json['category'])['name']?.toString(),
      typeName: asJsonMap(json['type'])['name']?.toString(),
      address: asJsonMap(json['location'])['address']?.toString(),
      agencyName: asJsonMap(json['agency'])['name']?.toString(),
      latitude: double.tryParse(
        '${json['latitude'] ?? asJsonMap(json['location'])['latitude'] ?? ''}',
      ),
      longitude: double.tryParse(
        '${json['longitude'] ?? asJsonMap(json['location'])['longitude'] ?? ''}',
      ),
      createdAt: DateTime.tryParse('${json['created_at'] ?? ''}'),
    );
  }
}

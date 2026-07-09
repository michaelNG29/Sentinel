import 'package:crovia_sentinel/core/utils/json.dart';

class IncidentCategory {
  const IncidentCategory({
    required this.id,
    required this.name,
    this.description,
  });

  final int id;
  final String name;
  final String? description;

  factory IncidentCategory.fromJson(JsonMap json) {
    return IncidentCategory(
      id: int.tryParse('${json['id'] ?? 0}') ?? 0,
      name: '${json['name'] ?? ''}',
      description: json['description']?.toString(),
    );
  }
}

class IncidentType {
  const IncidentType({
    required this.id,
    required this.categoryId,
    required this.name,
    this.description,
  });

  final int id;
  final int categoryId;
  final String name;
  final String? description;

  factory IncidentType.fromJson(JsonMap json) {
    return IncidentType(
      id: int.tryParse('${json['id'] ?? 0}') ?? 0,
      categoryId: int.tryParse('${json['incident_category_id'] ?? 0}') ?? 0,
      name: '${json['name'] ?? ''}',
      description: json['description']?.toString(),
    );
  }
}

class IncidentTaxonomy {
  const IncidentTaxonomy({required this.categories, required this.types});

  final List<IncidentCategory> categories;
  final List<IncidentType> types;

  factory IncidentTaxonomy.fromJson(JsonMap json) {
    final categories = (json['categories'] as List? ?? const [])
        .map((item) => IncidentCategory.fromJson(asJsonMap(item)))
        .toList();
    final types = (json['types'] as List? ?? const [])
        .map((item) => IncidentType.fromJson(asJsonMap(item)))
        .toList();

    return IncidentTaxonomy(categories: categories, types: types);
  }
}

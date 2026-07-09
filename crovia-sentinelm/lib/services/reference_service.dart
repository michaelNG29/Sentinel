import 'package:crovia_sentinel/core/network/api_client.dart';
import 'package:crovia_sentinel/core/network/api_exception.dart';
import 'package:crovia_sentinel/core/utils/json.dart';
import 'package:crovia_sentinel/models/incident_taxonomy.dart';
import 'package:dio/dio.dart';

class ReferenceService {
  ReferenceService(this._client);

  final ApiClient _client;

  Future<IncidentTaxonomy> incidentTaxonomy() async {
    try {
      final response = await _client.dio.get('/incident-taxonomy');
      return IncidentTaxonomy.fromJson(asJsonMap(response.data));
    } on DioException catch (error) {
      throw ApiException.fromDio(error);
    }
  }
}

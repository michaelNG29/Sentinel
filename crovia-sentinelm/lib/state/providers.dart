import 'package:crovia_sentinel/core/network/api_client.dart';
import 'package:crovia_sentinel/core/storage/token_storage.dart';
import 'package:crovia_sentinel/models/agency.dart';
import 'package:crovia_sentinel/models/incident.dart';
import 'package:crovia_sentinel/models/incident_taxonomy.dart';
import 'package:crovia_sentinel/models/missing_person.dart';
import 'package:crovia_sentinel/models/sos_alert.dart';
import 'package:crovia_sentinel/services/agency_service.dart';
import 'package:crovia_sentinel/services/auth_service.dart';
import 'package:crovia_sentinel/services/incident_service.dart';
import 'package:crovia_sentinel/services/missing_person_service.dart';
import 'package:crovia_sentinel/services/reference_service.dart';
import 'package:crovia_sentinel/services/sos_service.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

final tokenStorageProvider = Provider<TokenStorage>((ref) => TokenStorage());

final apiClientProvider = Provider<ApiClient>((ref) {
  return ApiClient(ref.watch(tokenStorageProvider));
});

final authServiceProvider = Provider<AuthService>((ref) {
  return AuthService(ref.watch(apiClientProvider));
});

final referenceServiceProvider = Provider<ReferenceService>((ref) {
  return ReferenceService(ref.watch(apiClientProvider));
});

final incidentServiceProvider = Provider<IncidentService>((ref) {
  return IncidentService(ref.watch(apiClientProvider));
});

final sosServiceProvider = Provider<SosService>((ref) {
  return SosService(ref.watch(apiClientProvider));
});

final agencyServiceProvider = Provider<AgencyService>((ref) {
  return AgencyService(ref.watch(apiClientProvider));
});

final missingPersonServiceProvider = Provider<MissingPersonService>((ref) {
  return MissingPersonService(ref.watch(apiClientProvider));
});

final incidentTaxonomyProvider = FutureProvider<IncidentTaxonomy>((ref) {
  return ref.watch(referenceServiceProvider).incidentTaxonomy();
});

final incidentsProvider = FutureProvider.autoDispose<List<Incident>>((ref) {
  return ref.watch(incidentServiceProvider).all();
});

final sosAlertsProvider = FutureProvider.autoDispose<List<SosAlert>>((ref) {
  return ref.watch(sosServiceProvider).all();
});

final agenciesProvider = FutureProvider.autoDispose<List<Agency>>((ref) {
  return ref.watch(agencyServiceProvider).all();
});

final missingPeopleProvider =
    FutureProvider.autoDispose<List<MissingPerson>>((ref) {
  return ref.watch(missingPersonServiceProvider).all();
});

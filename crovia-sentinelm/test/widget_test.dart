import 'package:crovia_sentinel/app/app.dart';
import 'package:crovia_sentinel/core/storage/token_storage.dart';
import 'package:crovia_sentinel/state/providers.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

void main() {
  testWidgets('Crovia app starts', (WidgetTester tester) async {
    await tester.pumpWidget(
      ProviderScope(
        overrides: [
          tokenStorageProvider.overrideWithValue(_FakeTokenStorage()),
        ],
        child: const CroviaApp(),
      ),
    );

    await tester.pump();

    expect(find.text('Crovia Sentinel'), findsWidgets);
  });
}

class _FakeTokenStorage extends TokenStorage {
  @override
  Future<String?> readToken() async => null;

  @override
  Future<void> writeToken(String token) async {}

  @override
  Future<void> clear() async {}
}

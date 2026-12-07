import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:rt_pro/main.dart';

void main() {
  testWidgets('renders RT Pro login screen', (WidgetTester tester) async {
    await tester.pumpWidget(const ProviderScope(child: RtProApp()));
    await tester.pumpAndSettle();

    expect(find.text('RT Pro'), findsOneWidget);
    expect(find.text('Masuk'), findsOneWidget);
  });
}

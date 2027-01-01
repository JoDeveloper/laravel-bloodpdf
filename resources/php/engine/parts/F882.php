<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F882 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l8 = ($__bloodpdfEngineG0 - 416) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$t1 = (namespace\__loadI328U($l2));
if ($t1 === 0) { goto B27; } elseif ($t1 === 1) { goto B28; } elseif ($t1 === 2) { goto B28; } elseif ($t1 === 3) { goto B30; } elseif ($t1 === 4) { goto B11; } elseif ($t1 === 5) { goto B26; } elseif ($t1 === 6) { goto B25; } elseif ($t1 === 7) { goto B24; } elseif ($t1 === 8) { goto B29; } elseif ($t1 === 9) { goto B23; } elseif ($t1 === 10) { goto B22; } else { goto B11; }
B30:
F720::run(($l8 + 336) & 0xFFFFFFFF, ($l0 + 2496) & 0xFFFFFFFF, $l3, ($l2 + 8) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l8 + 336)) === 0))) { goto B11; }
$l9 = (namespace\__loadI64($l8 + 360));
namespace\__storeI64($l8 + 384, $l9);
$l10 = (namespace\__loadI64($l8 + 352));
namespace\__storeI64($l8 + 376, $l10);
$l11 = (namespace\__loadI64($l8 + 344));
namespace\__storeI64($l8 + 368, $l11);
$l6 = (int)(($l9 < -6917529027641081856));
F515::run($l7, ($l6) ? (($l8 + 368) & 0xFFFFFFFF) : (($l11 & 0xFFFFFFFF)), ($l6) ? (((($l9 >> 56) & 255)) & 31) : $l10, 792669349);
if ((((namespace\__loadI64($l8 + 384)) < 1))) { goto B11; }
namespace\f64(($l8 + 368) & 0xFFFFFFFF);
goto B11;
B29:
$l2 = 0;
$l5 = (namespace\__loadI32($l6));
if ((($l5 === 0))) { goto B57; }
$l2 = ($l5 + 4294967295) & 0xFFFFFFFF;
namespace\__storeI32($l6, $l2);
B57:
F2040::run(($l8 + 96) & 0xFFFFFFFF, $l1, $l2, 0);
$l9 = (namespace\__loadI64($l8 + 112));
namespace\__storeI64($l8 + 208, $l9);
$l10 = (namespace\__loadI64($l8 + 104));
namespace\__storeI64($l8 + 200, $l10);
$l2 = (namespace\__loadI32($l8 + 100));
namespace\__storeI32($l8 + 196, $l2);
$l6 = (namespace\__loadI32($l8 + 96));
namespace\__storeI32($l8 + 192, $l6);
$l11 = (namespace\__loadI64($l7 + 16));
$t16 = namespace\__loadI64($l7 + 8);
if ((((int)(($l11 !== (PHP_INT_MIN)))) & ((int)((($l11 | $t16) !== 0))))) { goto B78; }
if ((namespace\__ltu64(-6917529027641081857, $l9))) { goto B78; }
namespace\__storeI64($l7 + 16, $l9);
namespace\__storeI64($l7 + 8, $l10);
namespace\__storeI32($l7 + 4, $l2);
namespace\__storeI32($l7, $l6);
goto B11;
B78:
$l2 = (int)(($l9 < -6917529027641081856));
F515::run($l7, ($l2) ? (($l8 + 192) & 0xFFFFFFFF) : $l6, ($l2) ? (((($l9 >> 56) & 255)) & 31) : $l10, 792669349);
if ((($l9 < 1))) { goto B11; }
if ((((namespace\__loadI64($l8 + 208)) < 1))) { goto B11; }
namespace\f64(($l8 + 192) & 0xFFFFFFFF);
goto B11;
B28:
if (((($l5 & 1) === 0))) { goto B11; }
F2034::run(($l8 + 144) & 0xFFFFFFFF, $l2);
$l10 = (namespace\__loadI64($l8 + 160));
namespace\__storeI64($l8 + 304, $l10);
namespace\__storeI64($l8 + 296, (namespace\__loadI64($l8 + 152)));
namespace\__storeI64($l8 + 288, (namespace\__loadI64($l8 + 144)));
$t26 = namespace\__loadI64((($l0 + 4588) & 0xFFFFFFFF));
$t27 = namespace\__loadI32((($l0 + 4596) & 0xFFFFFFFF));
$l9 = (F1935::run($t26, $t27, ($l8 + 288) & 0xFFFFFFFF));
if ((($l10 < 1))) { goto B116; }
namespace\f64(($l8 + 288) & 0xFFFFFFFF);
B116:
if (((($l9 & 255) !== 1))) { goto B11; }
F2041::run(($l8 + 120) & 0xFFFFFFFF, (((($l9 >> 32) & 4294967295)) & 0xFFFFFFFF));
$l9 = (namespace\__loadI64($l8 + 136));
namespace\__storeI64($l8 + 184, $l9);
$l10 = (namespace\__loadI64($l8 + 128));
namespace\__storeI64($l8 + 176, $l10);
$l2 = (namespace\__loadI32($l8 + 124));
namespace\__storeI32($l8 + 172, $l2);
$l6 = (namespace\__loadI32($l8 + 120));
namespace\__storeI32($l8 + 168, $l6);
$l11 = (namespace\__loadI64($l7 + 16));
$t36 = namespace\__loadI64($l7 + 8);
if ((((int)(($l11 !== (PHP_INT_MIN)))) & ((int)((($l11 | $t36) !== 0))))) { goto B21; }
if ((!namespace\__ltu64($l9, -6917529027641081856))) { goto B21; }
namespace\__storeI64($l7 + 16, $l9);
namespace\__storeI64($l7 + 8, $l10);
namespace\__storeI32($l7 + 4, $l2);
namespace\__storeI32($l7, $l6);
goto B11;
B27:
$t39 = namespace\__loadI32($l2 + 8);
$l9 = (namespace\__loadI64($l2 + 24));
$l6 = (int)(($l9 < -6917529027641081856));
$t41 = namespace\__loadI64($l2 + 16);
F515::run($l7, ($l6) ? (($l2 + 8) & 0xFFFFFFFF) : $t39, ($l6) ? (((($l9 >> 56) & 255)) & 31) : $t41, 792669349);
goto B11;
B26:
$l6 = ($l2 + 8) & 0xFFFFFFFF;
$l2 = (namespace\__loadI328U($l2 + 32));
if (((($l4 & 1) === 0))) { goto B13; }
F2037::run(($l8 + 312) & 0xFFFFFFFF, ($l0 + 2496) & 0xFFFFFFFF, $l0, $l3, $l6);
$l9 = (namespace\__loadI64($l8 + 320));
if ((($l9 === 0))) { goto B14; }
$l5 = (namespace\__loadI32($l8 + 312));
$l6 = (namespace\__loadI32((((($l5 + (((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF)));
if ((((namespace\__loadI64($l8 + 328)) === 0))) { goto B12; }
namespace\f85($l5);
goto B12;
B25:
$l6 = ($l2 + 8) & 0xFFFFFFFF;
$l1 = (namespace\__loadI328U($l2 + 56));
if (((($l4 & 1) === 0))) { goto B16; }
F2037::run(($l8 + 392) & 0xFFFFFFFF, ($l0 + 2496) & 0xFFFFFFFF, $l0, $l3, $l6);
goto B15;
B24:
$l2 = (namespace\__loadI32($l6));
F2040::run(($l8 + 72) & 0xFFFFFFFF, $l1, $l2, 1);
$l9 = (namespace\__loadI64($l8 + 88));
namespace\__storeI64($l8 + 232, $l9);
$l10 = (namespace\__loadI64($l8 + 80));
namespace\__storeI64($l8 + 224, $l10);
$l0 = (namespace\__loadI32($l8 + 76));
namespace\__storeI32($l8 + 220, $l0);
$l5 = (namespace\__loadI32($l8 + 72));
namespace\__storeI32($l8 + 216, $l5);
$l11 = (namespace\__loadI64($l7 + 16));
$t58 = namespace\__loadI64($l7 + 8);
if ((((int)(($l11 !== (PHP_INT_MIN)))) & ((int)((($l11 | $t58) !== 0))))) { goto B18; }
if ((!namespace\__ltu64($l9, -6917529027641081856))) { goto B18; }
namespace\__storeI64($l7 + 16, $l9);
namespace\__storeI64($l7 + 8, $l10);
namespace\__storeI32($l7 + 4, $l0);
namespace\__storeI32($l7, $l5);
goto B17;
B23:
$l7 = ((namespace\__loadI32($l6)) + 1) & 0xFFFFFFFF;
if (($l7)) { goto B19; }
namespace\f45(396334674, 110);
namespace\__trap();
B22:
$l7 = (namespace\__loadI32($l6));
if (($l7)) { goto B20; }
goto B11;
B21:
$l2 = (int)(($l9 < -6917529027641081856));
F515::run($l7, ($l2) ? (($l8 + 168) & 0xFFFFFFFF) : $l6, ($l2) ? (((($l9 >> 56) & 255)) & 31) : $l10, 792669349);
if ((($l9 < 1))) { goto B11; }
if ((((namespace\__loadI64($l8 + 184)) < 1))) { goto B11; }
namespace\f64(($l8 + 168) & 0xFFFFFFFF);
goto B11;
B20:
namespace\__storeI32($l6, ($l7 + 4294967295) & 0xFFFFFFFF);
goto B11;
B19:
namespace\__storeI32($l6, $l7);
goto B11;
B18:
$l0 = (int)(($l9 < -6917529027641081856));
F515::run($l7, ($l0) ? (($l8 + 216) & 0xFFFFFFFF) : $l5, ($l0) ? (((($l9 >> 56) & 255)) & 31) : $l10, 792669349);
if ((($l9 < 1))) { goto B17; }
if ((((namespace\__loadI64($l8 + 232)) < 1))) { goto B17; }
namespace\f64(($l8 + 216) & 0xFFFFFFFF);
B17:
$l7 = ($l2 + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B251; }
namespace\__storeI32($l6, $l7);
goto B11;
B251:
namespace\f45(396334674, 88);
namespace\__trap();
B16:
$t72 = namespace\__loadI64((($l0 + 4588) & 0xFFFFFFFF));
$t73 = namespace\__loadI32((($l0 + 4596) & 0xFFFFFFFF));
$l9 = (F1935::run($t72, $t73, $l6));
if (((($l9 & 255) !== 1))) { goto B261; }
namespace\f75(($l8 + 56) & 0xFFFFFFFF, 0, 0, 0, 4, 212958163);
$l10 = (namespace\__loadI64($l8 + 64));
$l6 = (namespace\__loadI32($l8 + 56));
namespace\__storeI6432($l6, (($l9 >> 32) & 4294967295));
namespace\__storeI64($l8 + 400, 1);
namespace\__storeI64($l8 + 408, $l10);
namespace\__storeI32($l8 + 392, $l6);
goto B15;
B261:
namespace\__zero24($l8 + 392);
$l9 = (namespace\__loadI64($l2 + 24));
$t79 = namespace\__loadI64($l2 + 16);
$l5 = (int)(($l9 < -6917529027641081856));
$l11 = ($l5) ? (((($l9 >> 56) & 255)) & 31) : $t79;
$l3 = ($l11 & 0xFFFFFFFF);
$t80 = namespace\__loadI32($l2 + 8);
$l12 = ($l5) ? $l6 : $t80;
$l9 = (namespace\__loadI64($l0 + 4304));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B293; }
$l5 = ((namespace\__loadI32($l0 + 4296)) + $l6) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64((($l5 + 16) & 0xFFFFFFFF)));
$t85 = namespace\__loadI64((($l5 + 8) & 0xFFFFFFFF));
$l4 = (int)(($l10 < -6917529027641081856));
if ((((($l4) ? (((($l10 >> 56) & 255)) & 31) : $t85) !== $l11))) { goto B298; }
if ((($l11 === 0))) { goto B307; }
$t88 = namespace\__loadI32($l5);
if (((namespace\f21(($l4) ? $l5 : $t88, $l12, $l3)))) { goto B298; }
B307:
$l5 = (namespace\__loadI32((($l5 + 24) & 0xFFFFFFFF)));
namespace\__storeI32((namespace\f74(($l8 + 392) & 0xFFFFFFFF, 4, 212958163)), $l5);
B298:
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l6 = ($l6 + 32) & 0xFFFFFFFF;
continue 1;
}
B293:
if ((((namespace\__loadI64($l8 + 400)) !== 0))) { goto B15; }
namespace\__storeI32((namespace\f74(($l8 + 392) & 0xFFFFFFFF, 4, 212958163)), 0);
B15:
$l4 = ($l2 + 32) & 0xFFFFFFFF;
$l13 = (namespace\__loadI64($l8 + 400));
$l3 = (namespace\__loadI32($l8 + 392));
$l6 = $l3;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l9))) { goto B342; }
if ((($l9 === 0))) { goto B345; }
$t100 = namespace\__loadI32($l2 + 32);
$l10 = (namespace\__loadI64($l2 + 48));
$l5 = (int)(($l10 < -6917529027641081856));
$t102 = namespace\__loadI64($l2 + 40);
F515::run($l7, ($l5) ? $l4 : $t100, ($l5) ? (((($l10 >> 56) & 255)) & 31) : $t102, 792669349);
B345:
$t103 = namespace\__loadI32($l6);
F795::run(($l8 + 32) & 0xFFFFFFFF, $l1, $t103);
$l10 = (namespace\__loadI64($l8 + 48));
namespace\__storeI64($l8 + 256, $l10);
$l11 = (namespace\__loadI64($l8 + 40));
namespace\__storeI64($l8 + 248, $l11);
$l0 = (namespace\__loadI32($l8 + 36));
namespace\__storeI32($l8 + 244, $l0);
$l5 = (namespace\__loadI32($l8 + 32));
namespace\__storeI32($l8 + 240, $l5);
$l14 = (namespace\__loadI64($l7 + 16));
$t109 = namespace\__loadI64($l7 + 8);
if ((((int)(($l14 !== (PHP_INT_MIN)))) & ((int)((($l14 | $t109) !== 0))))) { goto B341; }
if ((namespace\__ltu64(-6917529027641081857, $l10))) { goto B341; }
namespace\__storeI64($l7 + 16, $l10);
namespace\__storeI64($l7 + 8, $l11);
namespace\__storeI32($l7 + 4, $l0);
namespace\__storeI32($l7, $l5);
goto B340;
B342:
if ((((namespace\__loadI64($l8 + 408)) === 0))) { goto B11; }
namespace\f85($l3);
goto B11;
B341:
$l0 = (int)(($l10 < -6917529027641081856));
F515::run($l7, ($l0) ? (($l8 + 240) & 0xFFFFFFFF) : $l5, ($l0) ? (((($l10 >> 56) & 255)) & 31) : $l11, 792669349);
if ((($l10 < 1))) { goto B340; }
if ((((namespace\__loadI64($l8 + 256)) < 1))) { goto B340; }
namespace\f64(($l8 + 240) & 0xFFFFFFFF);
B340:
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l6 = ($l6 + 4) & 0xFFFFFFFF;
continue 1;
}
B14:
$l6 = 0;
if ((((namespace\__loadI64($l8 + 328)) === 0))) { goto B12; }
namespace\f85((namespace\__loadI6432U($l8 + 312)));
goto B12;
B13:
$l6 = (F1934::run($l0, $l6));
B12:
F795::run(($l8 + 8) & 0xFFFFFFFF, $l2, $l6);
$l9 = (namespace\__loadI64($l8 + 24));
namespace\__storeI64($l8 + 280, $l9);
$l10 = (namespace\__loadI64($l8 + 16));
namespace\__storeI64($l8 + 272, $l10);
$l2 = (namespace\__loadI32($l8 + 12));
namespace\__storeI32($l8 + 268, $l2);
$l6 = (namespace\__loadI32($l8 + 8));
namespace\__storeI32($l8 + 264, $l6);
$l11 = (namespace\__loadI64($l7 + 16));
$t126 = namespace\__loadI64($l7 + 8);
if ((((int)(($l11 !== (PHP_INT_MIN)))) & ((int)((($l11 | $t126) !== 0))))) { goto B426; }
if ((namespace\__ltu64(-6917529027641081857, $l9))) { goto B426; }
namespace\__storeI64($l7 + 16, $l9);
namespace\__storeI64($l7 + 8, $l10);
namespace\__storeI32($l7 + 4, $l2);
namespace\__storeI32($l7, $l6);
goto B11;
B426:
$l2 = (int)(($l9 < -6917529027641081856));
F515::run($l7, ($l2) ? (($l8 + 264) & 0xFFFFFFFF) : $l6, ($l2) ? (((($l9 >> 56) & 255)) & 31) : $l10, 792669349);
if ((($l9 < 1))) { goto B11; }
if ((((namespace\__loadI64($l8 + 280)) < 1))) { goto B11; }
namespace\f64(($l8 + 264) & 0xFFFFFFFF);
B11:
$__bloodpdfEngineG0 = ($l8 + 416) & 0xFFFFFFFF;
}
}

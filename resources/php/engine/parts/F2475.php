<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2475 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l5 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = namespace\__loadI32($l3);
$l6 = (namespace\__loadI64($l3 + 16));
$l7 = (int)(($l6 < -6917529027641081856));
$l8 = ($l7) ? $l3 : $t0;
$l9 = 17;
$l10 = 1084835;
$t2 = namespace\__loadI64($l3 + 8);
$l11 = ($l7) ? (((($l6 >> 56) & 255)) & 31) : $t2;
if ((($l11 !== 9))) { goto B29; }
if (((namespace\f21($l8, 1059136, 9)))) { goto B29; }
$l9 = 30;
$l12 = 1;
$l10 = 1084804;
goto B28;
B29:
$l12 = 0;
B28:
$l13 = 0;
namespace\__store24($l5 + 264, 0, $l9, $l10);
$l14 = ($l11 & 0xFFFFFFFF);
$l15 = (($l5 + 240) & 0xFFFFFFFF) | 4;
$l16 = 1097744;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 !== 4294967295))) { goto B56; }
$l17 = 0;
goto B53;
B56:
namespace\__storeI64($l15, 0);
namespace\__storeI64($l15 + 8, 0);
namespace\__storeI32($l15 + 16, 0);
namespace\__storeI32($l5 + 240, 1097744);
$t7 = namespace\__loadI64($l1 + 152);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B66; }
$l18 = ((namespace\__loadI32($l1 + 144)) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l18 + 27) & 0xFFFFFFFF))) !== 1))) { goto B71; }
F2469::run(($l5 + 216) & 0xFFFFFFFF, $l1, $l2, $l4);
goto B70;
B71:
F2474::run(($l5 + 216) & 0xFFFFFFFF, $l1, $l2);
B70:
$l19 = 0;
$l20 = 1097744;
$l17 = 0;
$l21 = (namespace\__loadI64($l5 + 232));
$l22 = (namespace\__loadI64($l5 + 224));
$l23 = (namespace\__loadI32($l5 + 216));
$l24 = 0;
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l25 === $l22))) { goto B108; }
$l2 = ($l23 + (namespace\__mul32((($l25 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$t16 = namespace\__loadI32($l2);
$l9 = (namespace\__loadI64($l2 + 16));
$l3 = (int)(($l9 < -6917529027641081856));
$l10 = ($l3) ? $l2 : $t16;
$l25 = (\is_int($v64 = $l25 + 1) ? $v64 : namespace\__add64($l25, 1));
$l7 = ($l2 + 24) & 0xFFFFFFFF;
$l6 = ((($l9 >> 56) & 255)) & 31;
$l26 = (namespace\__loadI64($l2 + 8));
$l27 = ($l3) ? $l6 : $l26;
if ((($l27 !== $l11))) { goto B107; }
if ((($l11 === 0))) { goto B125; }
if (((namespace\f21($l10, $l8, $l14)))) { goto B107; }
B125:
F1742::run(($l5 + 48) & 0xFFFFFFFF, $l7);
namespace\__storeI32($l5 + 196, 0);
namespace\__storeI64($l5 + 208, (namespace\__loadI64($l5 + 64)));
namespace\__storeI64($l5 + 200, (namespace\__loadI64($l5 + 56)));
namespace\__storeI32($l5 + 192, (namespace\__loadI32($l5 + 48)));
F1236::run(($l5 + 120) & 0xFFFFFFFF, ($l5 + 192) & 0xFFFFFFFF, 44);
if ((((namespace\__loadI64($l5 + 208)) < 1))) { goto B141; }
namespace\f64(($l5 + 192) & 0xFFFFFFFF);
B141:
$l27 = (namespace\__loadI64($l5 + 136));
$l10 = (namespace\__loadI32($l5 + 120));
$l26 = (namespace\__loadI64($l5 + 128));
if (((($l12 | ((int)(($l26 === 1)))) !== 1))) { goto B151; }
$l9 = (\is_int($v64 = $l26 + 1) ? $v64 : namespace\__add64($l26, 1));
$l2 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
if ((($l9 === 0))) { goto B106; }
namespace\f65(($l5 + 24) & 0xFFFFFFFF, $l2);
$l6 = (namespace\__loadI64($l5 + 40));
namespace\__storeI64($l5 + 184, $l6);
namespace\__storeI64($l5 + 176, (namespace\__loadI64($l5 + 32)));
namespace\__storeI64($l5 + 168, (namespace\__loadI64($l5 + 24)));
$l3 = (namespace\f386(($l5 + 264) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF));
if ((($l6 < 1))) { goto B173; }
namespace\f64(($l5 + 168) & 0xFFFFFFFF);
B173:
$l2 = ($l2 + 24) & 0xFFFFFFFF;
if (($l3 & 1)) { continue 1; }
break;
}
B151:
if (((F2470::run($l7)) & 1)) { goto B106; }
namespace\f346($l10, $l26, $l27);
continue 1;
B108:
F325::run($l23, $l22, $l21);
$l2 = (int)(($l19 < -6917529027641081856));
$l9 = namespace\__add64((($l2) ? (((($l19 >> 56) & 255)) & 31) : $l24), -5);
if ((((4 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B100; }
$t42 = ($l9 & 0xFFFFFFFF);
if ($t42 === 0) { goto B104; } elseif ($t42 === 1) { goto B100; } elseif ($t42 === 2) { goto B101; } elseif ($t42 === 3) { goto B100; } elseif ($t42 === 4) { goto B103; } else { goto B104; }
B107:
$l27 = (\is_int($v64 = $l27 + -3) ? $v64 : namespace\__add64($l27, -3));
if ((((2 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B96; }
$t44 = ($l27 & 0xFFFFFFFF);
if ($t44 === 0) { goto B105; } elseif ($t44 === 1) { goto B96; } elseif ($t44 === 2) { goto B97; } else { goto B105; }
B106:
if ((($l26 === 0))) { goto B99; }
namespace\f65($l5, $l10);
$l9 = (namespace\__loadI64($l5 + 16));
$l24 = (namespace\__loadI64($l5 + 8));
$l17 = (namespace\__loadI32($l5 + 4));
$l20 = (namespace\__loadI32($l5));
namespace\f346($l10, $l26, $l27);
if ((($l19 < 1))) { goto B216; }
namespace\f64(($l5 + 240) & 0xFFFFFFFF);
B216:
namespace\__storeI64($l5 + 256, $l9);
namespace\__storeI64($l5 + 248, $l24);
namespace\__storeI32($l5 + 244, $l17);
namespace\__storeI32($l5 + 240, $l20);
$l19 = $l9;
continue 1;
B105:
if (((namespace\f21($l10, 1055886, 3)))) { goto B96; }
if (((F2470::run($l7)) & 1)) { goto B95; }
$l9 = (namespace\__loadI64($l2 + 16));
$l6 = ((($l9 >> 56) & 255)) & 31;
$l26 = (namespace\__loadI64($l2 + 8));
goto B96;
B104:
if ((((namespace\f21((($l19 < -6917529027641081856)) ? (($l5 + 240) & 0xFFFFFFFF) : $l20, 1060555, 5)) === 0))) { goto B102; }
goto B100;
B103:
if (((namespace\f21((($l19 < -6917529027641081856)) ? (($l5 + 240) & 0xFFFFFFFF) : $l20, 1059307, 9)))) { goto B100; }
B102:
$l16 = $l20;
$l13 = $l24;
goto B52;
B101:
if ((((namespace\f21(($l2) ? (($l5 + 240) & 0xFFFFFFFF) : $l20, 1051369, 7)) === 0))) { goto B98; }
B100:
$l13 = 0;
$l17 = 0;
$l16 = 1097744;
if ((($l19 < 1))) { goto B53; }
namespace\f64(($l5 + 240) & 0xFFFFFFFF);
goto B53;
B99:
namespace\f48(361966874, 71);
namespace\__trap();
B98:
if ((($l19 < 1))) { goto B269; }
namespace\f64(($l5 + 240) & 0xFFFFFFFF);
B269:
$l2 = (namespace\__loadI32($l18));
continue 2;
B97:
if (((namespace\f21($l10, 1089969, 5)))) { goto B96; }
$t68 = namespace\__loadI32($l2 + 24);
$l27 = (namespace\__loadI64($l2 + 40));
$l3 = (int)(($l27 < -6917529027641081856));
$l10 = ($l3) ? $l7 : $t68;
$t70 = namespace\__loadI64($l2 + 32);
$l27 = ($l3) ? (((($l27 >> 56) & 255)) & 31) : $t70;
if ((($l27 !== $l11))) { goto B287; }
if ((($l11 === 0))) { goto B286; }
if ((((namespace\f21($l10, $l8, $l14)) === 0))) { goto B286; }
B287:
if ((($l27 !== 3))) { goto B96; }
if (((namespace\f21($l10, 1055886, 3)))) { goto B96; }
B286:
if ((($l19 < 1))) { goto B304; }
namespace\f64(($l5 + 240) & 0xFFFFFFFF);
B304:
$l19 = 0;
namespace\__storeI64($l15, 0);
namespace\__storeI64($l15 + 8, 0);
$l17 = 0;
namespace\__storeI32($l15 + 16, 0);
$l20 = 1097744;
namespace\__storeI32($l5 + 240, 1097744);
$l24 = 0;
continue 1;
B96:
$l3 = (int)(($l9 < -6917529027641081856));
if ((((($l3) ? $l6 : $l26) !== 4))) { continue 1; }
$t80 = namespace\__loadI32($l2);
$t81 = namespace\__loadI32((($l3) ? $l2 : $t80));
if ((($l12 ^ 1) | ((int)(($t81 !== 1802723693))))) { continue 1; }
B95:
namespace\f65(($l5 + 96) & 0xFFFFFFFF, $l7);
$l6 = (namespace\__loadI64($l5 + 112));
namespace\__storeI64($l5 + 160, $l6);
namespace\__storeI64($l5 + 152, (namespace\__loadI64($l5 + 104)));
namespace\__storeI64($l5 + 144, (namespace\__loadI64($l5 + 96)));
F1742::run(($l5 + 72) & 0xFFFFFFFF, ($l5 + 144) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l5 + 88));
$l24 = (namespace\__loadI64($l5 + 80));
$l20 = (namespace\__loadI32($l5 + 72));
if ((($l6 < 1))) { goto B342; }
namespace\f64(($l5 + 144) & 0xFFFFFFFF);
B342:
if ((($l19 < 1))) { goto B347; }
namespace\f64(($l5 + 240) & 0xFFFFFFFF);
B347:
namespace\__storeI64($l5 + 256, $l9);
namespace\__storeI64($l5 + 248, $l24);
$l17 = 0;
namespace\__storeI32($l5 + 244, 0);
namespace\__storeI32($l5 + 240, $l20);
$l19 = $l9;
continue 1;
}
B66:
break;
}
namespace\f48(361966874, 22);
namespace\__trap();
B53:
$l19 = 0;
B52:
namespace\__storeI32($l0, $l16);
namespace\__storeI32($l0 + 4, $l17);
namespace\__storeI64($l0 + 8, $l13);
namespace\__storeI64($l0 + 16, $l19);
$__bloodpdfEngineG0 = ($l5 + 288) & 0xFFFFFFFF;
}
}

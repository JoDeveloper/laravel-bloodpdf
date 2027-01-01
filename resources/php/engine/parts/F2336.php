<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2336 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l3 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI64($l0 + 2816));
if ((($l4 === 0))) { goto B46; }
if ((($l2 === 0))) { goto B46; }
$l5 = -1;
$l6 = (namespace\__loadI32($l0 + 2808));
$l7 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
if ((($l4 === $l5))) { goto B46; }
$l8 = (namespace\__loadI328U($l7));
$l7 = ($l7 + 624) & 0xFFFFFFFF;
if ((($l8 !== 26))) { continue 1; }
break;
}
namespace\__zero24($l3 + 72);
$l9 = ($l1 + 72) & 0xFFFFFFFF;
$l10 = ($l0 + 3096) & 0xFFFFFFFF;
$l11 = ($l0 + 3120) & 0xFFFFFFFF;
$l12 = ($l3 + 24) & 0xFFFFFFFF;
$l13 = $l4;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = $l14;
if ((($l5 === $l4))) { goto B88; }
if (((($l5 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B87; }
namespace\f48(946600649, 44);
namespace\__trap();
B88:
if ((((namespace\__loadI64($l3 + 88)) === 0))) { goto B46; }
namespace\f85((namespace\__loadI6432U($l3 + 72)));
goto B46;
B87:
$l14 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l16 = namespace\__mul32((($l5 & 0xFFFFFFFF)), 624);
$l8 = ($l6 + $l16) & 0xFFFFFFFF;
$l7 = (namespace\__loadI328U($l8));
$t13 = ($l7 + 4294967294) & 0xFFFFFFFF;
if ($t13 === 0) { goto B108; } elseif ($t13 === 1) { goto B107; } else { goto B109; }
B109:
if ((($l7 === 11))) { goto B106; }
if ((($l7 !== 26))) { continue 1; }
if (($l15)) { continue 1; }
$l17 = (namespace\__loadF64($l8 + 32));
if ((($l17 <= (0.0)))) { continue 1; }
$l18 = (namespace\__loadF64($l8 + 40));
if ((($l18 <= (0.0)))) { continue 1; }
$l19 = (namespace\__loadF64($l8 + 24));
$l20 = (namespace\__loadF64($l8 + 16));
$l21 = (namespace\__loadI32($l8 + 8));
$l15 = 0;
if ((($l5 === 0))) { continue 1; }
$l7 = (namespace\__loadI328U((($l8 + 4294966672) & 0xFFFFFFFF)));
if ((($l7 !== 12))) { goto B140; }
$l7 = 4294966704;
$l15 = 4294966696;
$l22 = 4294966688;
$l23 = 4294966680;
goto B105;
B140:
$l15 = 0;
if ((($l5 === 1))) { continue 1; }
$l15 = 0;
if (($l7)) { continue 1; }
$l15 = 0;
if ((((namespace\__loadI328U((($l8 + 4294966048) & 0xFFFFFFFF))) !== 12))) { continue 1; }
$l7 = 4294966080;
$l15 = 4294966072;
$l22 = 4294966064;
$l23 = 4294966056;
goto B105;
B108:
namespace\__storeI32((namespace\f74(($l3 + 72) & 0xFFFFFFFF, 4, 1893201299)), $l15);
continue 1;
B107:
$l5 = (namespace\__loadI64($l3 + 80));
if ((($l5 === 0))) { continue 1; }
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
namespace\__storeI64($l3 + 80, $l5);
$l15 = (namespace\__loadI32((((namespace\__loadI32($l3 + 72)) + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
continue 1;
B106:
$l15 = ($l15 + 1) & 0xFFFFFFFF;
if (($l15)) { continue 1; }
namespace\f45(946600649, 65);
namespace\__trap();
B105:
$l24 = (namespace\__loadF64((($l8 + $l22) & 0xFFFFFFFF)));
$l25 = (namespace\__loadF64((($l8 + $l15) & 0xFFFFFFFF)));
$l26 = (namespace\__loadF64((($l8 + $l7) & 0xFFFFFFFF)));
$l27 = (namespace\__loadF64((($l8 + $l23) & 0xFFFFFFFF)));
if (((((int)(($l20 >= ($l27 + (-0.5))))) === 0))) { goto B194; }
if (((((int)(($l19 >= ($l24 + (-0.5))))) === 0))) { goto B194; }
if (((((int)((($l20 + $l17) <= (($l25 + $l27) + (0.5))))) === 0))) { goto B194; }
$l15 = 0;
if (((($l19 + $l18) <= (($l26 + $l24) + (0.5))))) { continue 1; }
B194:
$l28 = -1;
$l7 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = ($l7 + 96) & 0xFFFFFFFF;
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1));
if ((($l2 === $l28))) { continue 3; }
$l15 = (namespace\__loadI32($l7));
$l7 = $l8;
if ((($l15 !== $l21))) { continue 1; }
break;
}
$l15 = 0;
$l8 = ($l8 + 4294967128) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l8 + 88)) !== 1))) { continue 1; }
$l15 = 0;
$l22 = (namespace\__loadI32($l8 + 76));
if ((($l22 === 0))) { continue 1; }
$l23 = (namespace\__loadI32($l8 + 80));
$l29 = $l22;
$l30 = (\is_int($v64 = $l23 * $l29) ? $v64 : namespace\__mul64($l23, $l29));
$l15 = 0;
if ((($l23 === 0))) { continue 1; }
$l15 = 0;
if ((((524288 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { continue 1; }
$l31 = (float)$l22;
$l32 = namespace\__fdiv($l31, $l17);
$l33 = (namespace\f372(\floor(((($l27 - $l20) * $l32) + (1.0E-6))), 0.0, $l31));
$l34 = (float)$l23;
$l35 = namespace\__fdiv($l34, $l18);
$l36 = (namespace\f372(\floor(((($l24 - $l19) * $l35) + (1.0E-6))), 0.0, $l34));
$l27 = (namespace\f372(\ceil((((($l25 + $l27) - $l20) * $l32) + (-1.0E-6))), 0.0, $l31));
$l24 = (namespace\f372(\ceil((((($l26 + $l24) - $l19) * $l35) + (-1.0E-6))), 0.0, $l34));
$l15 = 0;
$l7 = namespace\__sat_u32($l27);
$l37 = namespace\__sat_u32($l33);
if ((($l7 <= $l37))) { continue 1; }
$l15 = 0;
$l38 = namespace\__sat_u32($l24);
$l39 = namespace\__sat_u32($l36);
if ((($l38 <= $l39))) { continue 1; }
$l40 = ($l38 - $l39) & 0xFFFFFFFF;
$l38 = ($l7 - $l37) & 0xFFFFFFFF;
if ((($l38 !== $l22))) { goto B265; }
$l15 = 0;
if ((($l40 === $l23))) { continue 1; }
B265:
break;
}
$l7 = (namespace\__loadI32($l0 + 3120));
$l28 = (namespace\__loadI64($l0 + 3128));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l28 === 0))) { goto B281; }
if ((((namespace\__loadI32($l7)) !== $l21))) { goto B287; }
if ((((namespace\__loadI32((($l7 + 4) & 0xFFFFFFFF))) !== $l37))) { goto B287; }
if ((((namespace\__loadI32((($l7 + 8) & 0xFFFFFFFF))) !== $l39))) { goto B287; }
if ((((namespace\__loadI32((($l7 + 12) & 0xFFFFFFFF))) !== $l38))) { goto B287; }
if ((((namespace\__loadI32((($l7 + 16) & 0xFFFFFFFF))) === $l40))) { goto B286; }
B287:
$l28 = (\is_int($v64 = $l28 + -1) ? $v64 : namespace\__add64($l28, -1));
$l7 = ($l7 + 24) & 0xFFFFFFFF;
continue 1;
B286:
break;
}
$l15 = (namespace\__loadI32($l7 + 20));
if (($l15)) { goto B280; }
B281:
$l7 = ((F375::run($l1, $l2)) + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B279; }
$l15 = (namespace\__loadI32($l0 + 3244));
if ((($l15 >= $l7))) { goto B319; }
namespace\__storeI32($l0 + 3244, $l7);
$l15 = $l7;
B319:
if ((((namespace\__loadI328U($l8 + 93)) !== 8))) { continue 1; }
if ((((namespace\__loadI64((($l8 + 56) & 0xFFFFFFFF))) !== 0))) { continue 1; }
if ((((namespace\__loadI64((($l8 + 32) & 0xFFFFFFFF))) !== 0))) { continue 1; }
if (((namespace\__loadI32($l8 + 84)))) { continue 1; }
$l41 = (namespace\__loadI328U($l8 + 89));
if ((($l41 > 1))) { continue 1; }
$l7 = ($l37 + $l38) & 0xFFFFFFFF;
if ((($l7 < $l37))) { goto B81; }
if ((($l7 > $l22))) { continue 1; }
$l7 = ($l39 + $l40) & 0xFFFFFFFF;
if ((($l7 < $l39))) { goto B80; }
if ((($l7 > $l23))) { continue 1; }
if ((((int)(($l38 === $l22))) & ((int)(($l40 === $l23))))) { continue 1; }
$l28 = (($l41 === 1)) ? 3 : 1;
F1943::run(($l3 + 144) & 0xFFFFFFFF, $l8, $l30, $l28);
if ((((namespace\__loadI328U($l3 + 144)) === 0))) { continue 1; }
$l42 = (namespace\__loadI64($l3 + 168));
$l30 = (namespace\__loadI64($l3 + 160));
$l6 = (namespace\__loadI32($l3 + 152));
$l43 = $l38;
$l44 = (\is_int($v64 = $l28 * $l43) ? $v64 : namespace\__mul64($l28, $l43));
$l13 = $l40;
namespace\f97(($l3 + 120) & 0xFFFFFFFF, (\is_int($v64 = $l44 * $l13) ? $v64 : namespace\__mul64($l44, $l13)));
$l45 = (\is_int($v64 = $l28 * $l29) ? $v64 : namespace\__mul64($l28, $l29));
$l7 = ($l28 & 0xFFFFFFFF);
$l8 = namespace\__mul32($l22, $l7);
$l7 = ($l6 + (namespace\__mul32((($l37 + (namespace\__mul32($l39, $l22))) & 0xFFFFFFFF), $l7))) & 0xFFFFFFFF;
$l28 = namespace\__mul64($l28, (namespace\__add64((namespace\__add64(((\is_int($v64 = $l39 * $l29) ? $v64 : namespace\__mul64($l39, $l29))), $l37)), $l43)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B375; }
if (((($l30 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B380; }
F1246::run(($l3 + 120) & 0xFFFFFFFF, (($l30 === 0)) ? 1298688 : $l7, $l44);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l28 = (\is_int($v64 = $l28 + $l45) ? $v64 : namespace\__add64($l28, $l45));
$l7 = ($l7 + $l8) & 0xFFFFFFFF;
continue 1;
B380:
break;
}
namespace\f48(1609232908, 163);
namespace\__trap();
B375:
if ((($l42 === 0))) { goto B394; }
namespace\f85($l6);
B394:
$l7 = (namespace\__loadI32($l3 + 120));
$l13 = (namespace\__loadI64($l3 + 128));
F303::run(($l3 + 96) & 0xFFFFFFFF, (($l13 === 0)) ? 1298688 : $l7, $l13);
if ((((namespace\__loadI64($l3 + 136)) === 0))) { goto B404; }
namespace\f85($l7);
B404:
namespace\__fill($__bloodpdfEngineM, $l12, 0, 48);
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l3 + 112)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l3 + 104)));
namespace\__storeI64($l3, (namespace\__loadI64($l3 + 96)));
$l7 = ($l15 + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B79; }
namespace\__storeI32($l0 + 3244, $l7);
$l13 = (namespace\__loadI64($l0 + 2864));
if ((($l13 === 0))) { goto B421; }
$l8 = (namespace\__loadI32($l0 + 2856));
if ((((namespace\__loadI32($l8 + 2788)) >= $l7))) { goto B421; }
if ((((namespace\__loadI64($l0 + 2872)) !== 0))) { goto B431; }
namespace\__store24($l3 + 144, 0, $l13, $l8);
F749::run(($l3 + 144) & 0xFFFFFFFF, $l13, $l13, 1893201299);
$l8 = (namespace\__loadI32($l3 + 144));
$l13 = (namespace\__loadI64($l3 + 152));
namespace\__store24($l0 + 2856, (namespace\__loadI64($l3 + 160)), $l13, $l8);
B431:
namespace\__storeI32($l8 + 2788, $l7);
B421:
$l7 = (namespace\f74($l11, 24, 1893201299));
namespace\__storeI32($l7 + 20, $l15);
namespace\__storeI32($l7 + 16, $l40);
namespace\__storeI32($l7 + 12, $l38);
namespace\__storeI32($l7 + 8, $l39);
namespace\__storeI32($l7 + 4, $l37);
namespace\__storeI32($l7, $l21);
$l7 = (F68::run($l10, 96, 1893201299));
namespace\__copy($__bloodpdfEngineM, $l7, $l3, 72);
namespace\__storeI3216($l7 + 94, 0);
namespace\__storeI32($l7 + 90, 134217984);
namespace\__storeI328($l7 + 89, $l41);
namespace\__storeI328($l7 + 88, 1);
namespace\__storeI32($l7 + 84, 0);
namespace\__storeI32($l7 + 80, $l40);
namespace\__storeI32($l7 + 76, $l38);
namespace\__storeI32($l7 + 72, $l15);
$l13 = (namespace\__loadI64($l0 + 2816));
$l6 = (namespace\__loadI32($l0 + 2808));
B280:
if ((!(($l5 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B78; }
$l18 = namespace\__fdiv($l18, $l34);
$l24 = $l18 * ((float)$l40);
$l17 = namespace\__fdiv($l17, $l31);
$l27 = $l17 * ((float)$l38);
$l18 = $l19 + ($l18 * ((float)$l39));
$l17 = $l20 + ($l17 * ((float)$l37));
if ((((namespace\__loadI64($l0 + 2824)) !== 0))) { goto B484; }
namespace\__store24($l3 + 144, 0, $l13, $l6);
F332::run(($l3 + 144) & 0xFFFFFFFF, $l13, $l13, 1893201299);
$l6 = (namespace\__loadI32($l3 + 144));
$l13 = (namespace\__loadI64($l3 + 152));
namespace\__store24($l0 + 2808, (namespace\__loadI64($l3 + 160)), $l13, $l6);
B484:
$l7 = ($l6 + $l16) & 0xFFFFFFFF;
F333::run($l7);
namespace\__storeF64($l7 + 40, $l24);
namespace\__storeF64($l7 + 32, $l27);
namespace\__storeF64($l7 + 24, $l18);
namespace\__storeF64($l7 + 16, $l17);
namespace\__storeI32($l7 + 8, $l15);
namespace\__storeI328($l7, 26);
continue 1;
B279:
break;
}
namespace\f45(946600649, 402);
namespace\__trap();
B81:
namespace\f45(1609232908, 63);
namespace\__trap();
B80:
namespace\f45(1609232908, 69);
namespace\__trap();
B79:
namespace\f45(946600649, 433);
namespace\__trap();
B78:
namespace\f48(946600649, 521);
namespace\__trap();
B46:
$__bloodpdfEngineG0 = ($l3 + 176) & 0xFFFFFFFF;
}
}

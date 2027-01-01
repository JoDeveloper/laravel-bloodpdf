<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2339 {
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
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l3 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI64($l0 + 2816));
if ((($l4 === 0))) { goto B50; }
if ((($l2 === 0))) { goto B50; }
$l5 = -1;
$l6 = (namespace\__loadI32($l0 + 2808));
$l7 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
if ((($l4 === $l5))) { goto B50; }
$l8 = (namespace\__loadI328U($l7));
$l7 = ($l7 + 624) & 0xFFFFFFFF;
if ((($l8 !== 26))) { continue 1; }
break;
}
$l9 = (F296::run($l1, $l2));
namespace\__zero24($l3 + 168);
$l10 = ($l1 + 72) & 0xFFFFFFFF;
$l11 = ($l0 + 3096) & 0xFFFFFFFF;
$l12 = ($l0 + 3120) & 0xFFFFFFFF;
$l13 = ($l3 + 24) & 0xFFFFFFFF;
$l14 = $l4;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = $l15;
if ((($l5 === $l4))) { goto B99; }
if (((($l5 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B98; }
namespace\f48(946600649, 47);
namespace\__trap();
B99:
if ((((namespace\__loadI64($l3 + 184)) === 0))) { goto B50; }
namespace\f85((namespace\__loadI6432U($l3 + 168)));
goto B50;
B98:
$l15 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l17 = namespace\__mul32((($l5 & 0xFFFFFFFF)), 624);
$l8 = ($l6 + $l17) & 0xFFFFFFFF;
$l7 = (namespace\__loadI328U($l8));
$t14 = ($l7 + 4294967294) & 0xFFFFFFFF;
if ($t14 === 0) { goto B119; } elseif ($t14 === 1) { goto B118; } else { goto B120; }
B120:
if ((($l7 === 11))) { goto B117; }
if ((($l7 !== 26))) { continue 1; }
if (($l16)) { continue 1; }
$l18 = (namespace\__loadF64($l8 + 32));
if ((($l18 <= (0.0)))) { continue 1; }
$l19 = (namespace\__loadF64($l8 + 40));
if ((($l19 <= (0.0)))) { continue 1; }
$l20 = (namespace\__loadF64($l8 + 24));
$l21 = (namespace\__loadF64($l8 + 16));
$l22 = (namespace\__loadI32($l8 + 8));
$l16 = 0;
if ((($l5 === 0))) { continue 1; }
$l7 = (namespace\__loadI328U((($l8 + 4294966672) & 0xFFFFFFFF)));
if ((($l7 !== 12))) { goto B151; }
$l7 = 4294966704;
$l16 = 4294966696;
$l23 = 4294966688;
$l24 = 4294966680;
goto B116;
B151:
$l16 = 0;
if ((($l5 === 1))) { continue 1; }
$l16 = 0;
if (($l7)) { continue 1; }
$l16 = 0;
if ((((namespace\__loadI328U((($l8 + 4294966048) & 0xFFFFFFFF))) !== 12))) { continue 1; }
$l7 = 4294966080;
$l16 = 4294966072;
$l23 = 4294966064;
$l24 = 4294966056;
goto B116;
B119:
namespace\__storeI32((namespace\f74(($l3 + 168) & 0xFFFFFFFF, 4, 1893201299)), $l16);
continue 1;
B118:
$l5 = (namespace\__loadI64($l3 + 176));
if ((($l5 === 0))) { continue 1; }
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
namespace\__storeI64($l3 + 176, $l5);
$l16 = (namespace\__loadI32((((namespace\__loadI32($l3 + 168)) + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
continue 1;
B117:
$l16 = ($l16 + 1) & 0xFFFFFFFF;
if (($l16)) { continue 1; }
namespace\f45(946600649, 68);
namespace\__trap();
B116:
$l25 = (namespace\__loadF64((($l8 + $l23) & 0xFFFFFFFF)));
$l26 = (namespace\__loadF64((($l8 + $l16) & 0xFFFFFFFF)));
$l27 = (namespace\__loadF64((($l8 + $l7) & 0xFFFFFFFF)));
$l28 = (namespace\__loadF64((($l8 + $l24) & 0xFFFFFFFF)));
if (((((int)(($l21 >= ($l28 + (-0.5))))) === 0))) { goto B205; }
if (((((int)(($l20 >= ($l25 + (-0.5))))) === 0))) { goto B205; }
if (((((int)((($l21 + $l18) <= (($l26 + $l28) + (0.5))))) === 0))) { goto B205; }
$l16 = 0;
if (((($l20 + $l19) <= (($l27 + $l25) + (0.5))))) { continue 1; }
B205:
$l29 = -1;
$l7 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = ($l7 + 96) & 0xFFFFFFFF;
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
if ((($l2 === $l29))) { continue 3; }
$l16 = (namespace\__loadI32($l7));
$l7 = $l8;
if ((($l16 !== $l22))) { continue 1; }
break;
}
$l16 = 0;
$l8 = ($l8 + 4294967128) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l8 + 88)) !== 1))) { continue 1; }
$l16 = 0;
$l23 = (namespace\__loadI32($l8 + 76));
if ((($l23 === 0))) { continue 1; }
$l24 = (namespace\__loadI32($l8 + 80));
$l30 = $l23;
$l31 = (\is_int($v64 = $l24 * $l30) ? $v64 : namespace\__mul64($l24, $l30));
$l16 = 0;
if ((($l24 === 0))) { continue 1; }
$l16 = 0;
if ((((524288 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { continue 1; }
$l32 = (float)$l23;
$l33 = namespace\__fdiv($l32, $l18);
$l34 = (namespace\f353(\floor(((($l28 - $l21) * $l33) + (1.0E-6))), 0.0, $l32));
$l35 = (float)$l24;
$l36 = namespace\__fdiv($l35, $l19);
$l37 = (namespace\f353(\floor(((($l25 - $l20) * $l36) + (1.0E-6))), 0.0, $l35));
$l28 = (namespace\f353(\ceil((((($l26 + $l28) - $l21) * $l33) + (-1.0E-6))), 0.0, $l32));
$l25 = (namespace\f353(\ceil((((($l27 + $l25) - $l20) * $l36) + (-1.0E-6))), 0.0, $l35));
$l16 = 0;
$l7 = namespace\__sat_u32($l28);
$l38 = namespace\__sat_u32($l34);
if ((($l7 <= $l38))) { continue 1; }
$l16 = 0;
$l39 = namespace\__sat_u32($l25);
$l40 = namespace\__sat_u32($l37);
if ((($l39 <= $l40))) { continue 1; }
$l41 = ($l39 - $l40) & 0xFFFFFFFF;
$l39 = ($l7 - $l38) & 0xFFFFFFFF;
if ((($l39 !== $l23))) { goto B276; }
$l16 = 0;
if ((($l41 === $l24))) { continue 1; }
B276:
$l7 = (namespace\__loadI32($l0 + 3120));
$l29 = (namespace\__loadI64($l0 + 3128));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 === 0))) { goto B288; }
if ((((namespace\__loadI32($l7)) !== $l22))) { goto B294; }
if ((((namespace\__loadI32((($l7 + 4) & 0xFFFFFFFF))) !== $l38))) { goto B294; }
if ((((namespace\__loadI32((($l7 + 8) & 0xFFFFFFFF))) !== $l40))) { goto B294; }
if ((((namespace\__loadI32((($l7 + 12) & 0xFFFFFFFF))) !== $l39))) { goto B294; }
if ((((namespace\__loadI32((($l7 + 16) & 0xFFFFFFFF))) === $l41))) { goto B293; }
B294:
$l29 = (\is_int($v64 = $l29 + -1) ? $v64 : namespace\__add64($l29, -1));
$l7 = ($l7 + 24) & 0xFFFFFFFF;
continue 1;
B293:
break;
}
$l16 = (namespace\__loadI32($l7 + 20));
if (($l16)) { goto B87; }
B288:
$l42 = (namespace\__loadI64($l0 + 3216));
$l29 = (\is_int($v64 = $l9 + $l42) ? $v64 : namespace\__add64($l9, $l42));
if (((($l29 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B95; }
$l16 = 0;
if ((((16777215 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
$l7 = ((F356::run($l1, $l2)) + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B94; }
$l16 = (namespace\__loadI32($l0 + 3260));
if ((($l16 >= $l7))) { goto B336; }
namespace\__storeI32($l0 + 3260, $l7);
$l16 = $l7;
B336:
if ((((namespace\__loadI328U($l8 + 93)) !== 8))) { continue 1; }
if ((((namespace\__loadI64((($l8 + 56) & 0xFFFFFFFF))) !== 0))) { continue 1; }
if ((((namespace\__loadI64((($l8 + 32) & 0xFFFFFFFF))) !== 0))) { continue 1; }
if (((namespace\__loadI32($l8 + 84)))) { continue 1; }
$l43 = (namespace\__loadI328U($l8 + 89));
if ((($l43 > 1))) { continue 1; }
$l7 = ($l38 + $l39) & 0xFFFFFFFF;
if ((($l7 < $l38))) { goto B93; }
if ((($l7 > $l23))) { continue 1; }
$l7 = ($l40 + $l41) & 0xFFFFFFFF;
if ((($l7 < $l40))) { goto B92; }
if ((($l7 > $l24))) { continue 1; }
if ((((int)(($l39 === $l23))) & ((int)(($l41 === $l24))))) { continue 1; }
$l44 = (($l43 === 1)) ? 3 : 1;
F1949::run(($l3 + 240) & 0xFFFFFFFF, $l8, $l31, $l44);
if ((((namespace\__loadI328U($l3 + 240)) === 0))) { continue 1; }
$l45 = (namespace\__loadI64($l3 + 264));
$l46 = (namespace\__loadI64($l3 + 256));
$l24 = (namespace\__loadI32($l3 + 248));
$l47 = $l39;
$l48 = (\is_int($v64 = $l44 * $l47) ? $v64 : namespace\__mul64($l44, $l47));
$l31 = $l41;
namespace\f97(($l3 + 216) & 0xFFFFFFFF, (\is_int($v64 = $l48 * $l31) ? $v64 : namespace\__mul64($l48, $l31)));
$l49 = (\is_int($v64 = $l44 * $l30) ? $v64 : namespace\__mul64($l44, $l30));
$l7 = ($l44 & 0xFFFFFFFF);
$l8 = namespace\__mul32($l23, $l7);
$l7 = ($l24 + (namespace\__mul32((($l38 + (namespace\__mul32($l40, $l23))) & 0xFFFFFFFF), $l7))) & 0xFFFFFFFF;
$l30 = namespace\__mul64($l44, (namespace\__add64((namespace\__add64(((\is_int($v64 = $l40 * $l30) ? $v64 : namespace\__mul64($l40, $l30))), $l38)), $l47)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l31 === 0))) { goto B392; }
if (((($l46 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B397; }
F1250::run(($l3 + 216) & 0xFFFFFFFF, (($l46 === 0)) ? 1299392 : $l7, $l48);
$l31 = (\is_int($v64 = $l31 + -1) ? $v64 : namespace\__add64($l31, -1));
$l30 = (\is_int($v64 = $l30 + $l49) ? $v64 : namespace\__add64($l30, $l49));
$l7 = ($l7 + $l8) & 0xFFFFFFFF;
continue 1;
B397:
break;
}
namespace\f48(1609232908, 163);
namespace\__trap();
B392:
if ((($l45 === 0))) { goto B411; }
namespace\f85($l24);
B411:
$l7 = (namespace\__loadI32($l3 + 216));
$l31 = (namespace\__loadI64($l3 + 224));
F283::run(($l3 + 192) & 0xFFFFFFFF, (($l31 === 0)) ? 1299392 : $l7, $l31);
if ((((namespace\__loadI64($l3 + 232)) === 0))) { goto B421; }
namespace\f85($l7);
B421:
namespace\__fill($__bloodpdfEngineM, $l13, 0, 48);
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l3 + 208)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l3 + 200)));
namespace\__storeI64($l3, (namespace\__loadI64($l3 + 192)));
namespace\__copy($__bloodpdfEngineM, ($l3 + 72) & 0xFFFFFFFF, $l3, 72);
namespace\__storeI3216($l3 + 166, 0);
namespace\__storeI32($l3 + 162, 134217984);
namespace\__storeI328($l3 + 161, $l43);
namespace\__storeI328($l3 + 160, 1);
namespace\__storeI32($l3 + 156, 0);
namespace\__storeI32($l3 + 152, $l41);
namespace\__storeI32($l3 + 148, $l39);
namespace\__storeI32($l3 + 144, $l16);
$t116 = namespace\__loadI64($l3 + 104);
$t117 = namespace\__loadI64($l3 + 80);
$t118 = namespace\__loadI64($l3 + 128);
$l31 = namespace\__add64(((\is_int($v64 = $t116 + $t117) ? $v64 : namespace\__add64($t116, $t117))), $t118);
if ((!namespace\__ltu64(((\is_int($v64 = 16777216 - $l29) ? $v64 : namespace\__sub64(16777216, $l29))), $l31))) { goto B443; }
F361::run(($l3 + 72) & 0xFFFFFFFF);
continue 1;
B443:
$l14 = (\is_int($v64 = $l31 + $l42) ? $v64 : namespace\__add64($l31, $l42));
namespace\__storeI64($l0 + 3216, $l14);
$l7 = ($l16 + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B91; }
namespace\__storeI32($l0 + 3260, $l7);
$l29 = (namespace\__loadI64($l0 + 2864));
if ((($l29 === 0))) { goto B88; }
$l8 = (namespace\__loadI32($l0 + 2856));
if ((((namespace\__loadI64($l0 + 2872)) !== 0))) { goto B90; }
namespace\__store24($l3 + 240, 0, $l29, $l8);
F738::run(($l3 + 240) & 0xFFFFFFFF, $l29, $l29, 1893201299);
$l8 = (namespace\__loadI32($l3 + 240));
$l29 = (namespace\__loadI64($l3 + 248));
$l31 = (namespace\__loadI64($l3 + 256));
namespace\__store24($l0 + 2856, $l31, $l29, $l8);
namespace\__storeI64($l8 + 2768, $l14);
if ((((namespace\__loadI32($l8 + 2796)) >= $l7))) { goto B88; }
if ((($l31 !== 0))) { goto B89; }
namespace\__store24($l3 + 240, 0, $l29, $l8);
F738::run(($l3 + 240) & 0xFFFFFFFF, $l29, $l29, 1893201299);
$l8 = (namespace\__loadI32($l3 + 240));
$l14 = (namespace\__loadI64($l3 + 248));
namespace\__storeI64($l0 + 2872, (namespace\__loadI64($l3 + 256)));
namespace\__storeI64($l0 + 2864, $l14);
namespace\__storeI32($l0 + 2856, $l8);
goto B89;
B95:
namespace\f45(946600649, 405);
namespace\__trap();
B94:
namespace\f45(946600649, 417);
namespace\__trap();
B93:
namespace\f45(1609232908, 63);
namespace\__trap();
B92:
namespace\f45(1609232908, 69);
namespace\__trap();
B91:
namespace\f45(946600649, 466);
namespace\__trap();
B90:
namespace\__storeI64($l8 + 2768, $l14);
if ((((namespace\__loadI32($l8 + 2796)) >= $l7))) { goto B88; }
B89:
namespace\__storeI32($l8 + 2796, $l7);
B88:
$l7 = (namespace\f74($l12, 24, 1893201299));
namespace\__storeI32($l7 + 20, $l16);
namespace\__storeI32($l7 + 16, $l41);
namespace\__storeI32($l7 + 12, $l39);
namespace\__storeI32($l7 + 8, $l40);
namespace\__storeI32($l7 + 4, $l38);
namespace\__storeI32($l7, $l22);
$t138 = F68::run($l11, 96, 1893201299);
namespace\__copy($__bloodpdfEngineM, $t138, ($l3 + 72) & 0xFFFFFFFF, 96);
$l14 = (namespace\__loadI64($l0 + 2816));
$l6 = (namespace\__loadI32($l0 + 2808));
B87:
if ((!(($l5 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B541; }
$l19 = namespace\__fdiv($l19, $l35);
$l25 = $l19 * ((float)$l41);
$l18 = namespace\__fdiv($l18, $l32);
$l28 = $l18 * ((float)$l39);
$l19 = $l20 + ($l19 * ((float)$l40));
$l18 = $l21 + ($l18 * ((float)$l38));
if ((((namespace\__loadI64($l0 + 2824)) !== 0))) { goto B550; }
namespace\__store24($l3 + 240, 0, $l14, $l6);
F313::run(($l3 + 240) & 0xFFFFFFFF, $l14, $l14, 1893201299);
$l6 = (namespace\__loadI32($l3 + 240));
$l14 = (namespace\__loadI64($l3 + 248));
namespace\__store24($l0 + 2808, (namespace\__loadI64($l3 + 256)), $l14, $l6);
B550:
$l7 = ($l6 + $l17) & 0xFFFFFFFF;
F314::run($l7);
namespace\__storeF64($l7 + 40, $l25);
namespace\__storeF64($l7 + 32, $l28);
namespace\__storeF64($l7 + 24, $l19);
namespace\__storeF64($l7 + 16, $l18);
namespace\__storeI32($l7 + 8, $l16);
namespace\__storeI328($l7, 26);
continue 1;
B541:
break;
}
namespace\f48(946600649, 563);
namespace\__trap();
B50:
$__bloodpdfEngineG0 = ($l3 + 272) & 0xFFFFFFFF;
}
}

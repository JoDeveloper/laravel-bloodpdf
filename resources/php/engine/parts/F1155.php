<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1155 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l8 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = ($l0 + 4200) & 0xFFFFFFFF;
$t0 = namespace\__loadI32($l0 + 4408);
$l10 = (namespace\__loadI64($l0 + 4416));
$t2 = namespace\__loadF64($l0 + 4584);
$t3 = namespace\__loadF64($l0 + 4616);
$t4 = namespace\__loadI328U($l0 + 4753);
$t5 = namespace\__loadI32($l0 + 4736);
$t6 = namespace\__loadF64($l0 + 4672);
$t7 = namespace\__loadI64($l0 + 4680);
$t8 = namespace\__loadI328U($l0 + 4755);
$t9 = namespace\__loadI32($l0 + 4360);
$l11 = (namespace\__loadI64($l0 + 4368));
F820::run($l0, $l9, (($l10 === 0)) ? 1299392 : $t0, $l10, $t2, $t3, $l2, $t4, $t5, $t6, $t7, $t8, $l1, (($l11 === 0)) ? 1299392 : $t9, $l11, $l5, $l6, $l7);
$l5 = 0;
$l6 = 0;
if (((($l3 & 255) === 0))) { goto B32; }
$l6 = 0;
if ((((namespace\__loadI64($l0 + 2864)) === 0))) { goto B32; }
$t14 = namespace\__loadI32($l0 + 2856);
$t15 = namespace\__loadI64($l0 + 4696);
$l6 = (F1140::run($t14, $t15, $l4));
B32:
$l1 = ($l0 + 4755) & 0xFFFFFFFF;
$l2 = ($l0 + 4680) & 0xFFFFFFFF;
$l3 = ($l0 + 4672) & 0xFFFFFFFF;
$l12 = ($l0 + 4736) & 0xFFFFFFFF;
if (((($l6 & 1) === 0))) { goto B48; }
if (((((namespace\__loadI328U($l0 + 3276)) & 1) === 0))) { goto B48; }
if (((namespace\__loadI32($l0 + 3248)))) { goto B48; }
$t22 = namespace\__loadI64($l0 + 3192);
$t23 = namespace\__loadI6432U($l0 + 3224);
if ((($t22 !== $t23))) { goto B48; }
F503::run(($l0 + 1896) & 0xFFFFFFFF, ($l0 + 4304) & 0xFFFFFFFF);
$t25 = namespace\__loadI64($l0 + 4664);
F504::run(($l0 + 2616) & 0xFFFFFFFF, $t25);
$l5 = 1;
B48:
$t26 = namespace\__loadI32($l0 + 4384);
$l7 = (namespace\__loadI64($l0 + 4392));
$t28 = namespace\__loadF64($l0 + 4584);
$t29 = namespace\__loadF64($l0 + 4616);
$t30 = namespace\__loadF64($l0 + 4624);
$t31 = namespace\__loadI328U($l0 + 4754);
$t32 = namespace\__loadF64($l0 + 4648);
F821::run($l0, $l9, (($l7 === 0)) ? 1299392 : $t26, $l7, $t28, $t29, $t30, $t31, $t32, $l12, $l3, $l2, $l1, ($l0 + 4688) & 0xFFFFFFFF);
$t33 = namespace\__loadI64($l0 + 2648);
$l6 = (namespace\__loadI32($l0 + 3224));
if ((!(($l6 ^ \PHP_INT_MIN) < ($t33 ^ \PHP_INT_MIN)))) { goto B85; }
if (((namespace\__loadI328U($l0 + 3268)))) { goto B91; }
$l10 = (namespace\__loadI64($l0 + 2864));
if ((($l10 === 0))) { goto B91; }
$l13 = (namespace\__loadF64((((((namespace\__loadI32($l0 + 2640)) + ((($l6 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 824) & 0xFFFFFFFF)));
$l7 = (namespace\__loadI64($l0 + 4696));
$l1 = (namespace\__loadI32($l0 + 2856));
if ((((namespace\__loadI64($l0 + 2872)) !== 0))) { goto B106; }
namespace\__store24($l8 + 8, 0, $l10, $l1);
F738::run(($l8 + 8) & 0xFFFFFFFF, $l10, $l10, 2506594973);
$l1 = (namespace\__loadI32($l8 + 8));
$l10 = (namespace\__loadI64($l8 + 16));
namespace\__store24($l0 + 2856, (namespace\__loadI64($l8 + 24)), $l10, $l1);
B106:
$l14 = (namespace\__loadI64($l1 + 2560));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B91; }
$l6 = (namespace\__loadI32($l1 + 2552));
$l15 = ($l7 & 0xFFFFFFFF);
$l0 = ($l6 + ((($l15 * 584) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l0 + 574) & 0xFFFFFFFF))) !== 1))) { goto B91; }
if ((($l13 <= (0.5)))) { goto B91; }
$l16 = (namespace\__loadF64((($l0 + 496) & 0xFFFFFFFF)));
if ((($l16 <= (0.5)))) { goto B91; }
if ((((\abs(($l13 - $l16))) <= (0.5)))) { goto B91; }
$l16 = namespace\__fdiv($l13, $l16);
$l10 = (namespace\__loadI64((($l0 + 136) & 0xFFFFFFFF)));
$l2 = (($l15 * 584) & 0xFFFFFFFF);
$l0 = 0;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l7))) { goto B150; }
$l3 = ($l6 + $l2) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64((($l3 + 136) & 0xFFFFFFFF)));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B84; }
$l9 = (namespace\__loadI32((($l3 + 128) & 0xFFFFFFFF)));
$l17 = (namespace\__loadF64((($l9 + $l0) & 0xFFFFFFFF)));
$l12 = 0;
if ((((namespace\__loadI64($l1 + 2568)) !== 0))) { goto B165; }
namespace\__store24($l8 + 8, 0, $l14, $l6);
F960::run(($l8 + 8) & 0xFFFFFFFF, $l14, $l14, 1759813029);
$l6 = (namespace\__loadI32($l8 + 8));
$l14 = (namespace\__loadI64($l8 + 16));
$l4 = (namespace\__loadI64($l8 + 24));
namespace\__store24($l1 + 2552, $l4, $l14, $l6);
$l3 = ($l6 + $l2) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64((($l3 + 136) & 0xFFFFFFFF)));
$l9 = (namespace\__loadI32((($l3 + 128) & 0xFFFFFFFF)));
$l12 = (int)(($l4 === 0));
B165:
if ((!(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B83; }
$l17 = $l16 * $l17;
$l3 = ($l6 + $l2) & 0xFFFFFFFF;
$l18 = ($l3 + 144) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l18)) !== 0))) { goto B194; }
namespace\__store24($l8 + 8, 0, $l11, $l9);
F764::run(($l8 + 8) & 0xFFFFFFFF, $l11, $l11, 1759813029);
$l9 = (namespace\__loadI32($l8 + 8));
$l11 = (namespace\__loadI64($l8 + 16));
namespace\__storeI64($l18, (namespace\__loadI64($l8 + 24)));
namespace\__storeI64((($l3 + 136) & 0xFFFFFFFF), $l11);
namespace\__storeI32((($l3 + 132) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l3 + 128) & 0xFFFFFFFF), $l9);
B194:
namespace\__storeF64((($l9 + $l0) & 0xFFFFFFFF), $l17);
$l11 = (namespace\__loadI64((($l3 + 160) & 0xFFFFFFFF)));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B216; }
$l3 = (namespace\__loadI32((($l3 + 152) & 0xFFFFFFFF)));
$l17 = (namespace\__loadF64((($l3 + $l0) & 0xFFFFFFFF)));
if ((($l12 === 0))) { goto B225; }
namespace\__store24($l8 + 8, 0, $l14, $l6);
F960::run(($l8 + 8) & 0xFFFFFFFF, $l14, $l14, 1759813029);
$l6 = (namespace\__loadI32($l8 + 8));
$l14 = (namespace\__loadI64($l8 + 16));
namespace\__store24($l1 + 2552, (namespace\__loadI64($l8 + 24)), $l14, $l6);
$l3 = ($l6 + $l2) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64((($l3 + 160) & 0xFFFFFFFF)));
$l3 = (namespace\__loadI32((($l3 + 152) & 0xFFFFFFFF)));
B225:
if ((!(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B82; }
$l17 = $l16 * $l17;
$l9 = ($l6 + $l2) & 0xFFFFFFFF;
$l12 = ($l9 + 168) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l12)) !== 0))) { goto B251; }
namespace\__store24($l8 + 8, 0, $l11, $l3);
F764::run(($l8 + 8) & 0xFFFFFFFF, $l11, $l11, 1759813029);
$l3 = (namespace\__loadI32($l8 + 8));
$l11 = (namespace\__loadI64($l8 + 16));
namespace\__storeI64($l12, (namespace\__loadI64($l8 + 24)));
namespace\__storeI64((($l9 + 160) & 0xFFFFFFFF), $l11);
namespace\__storeI32((($l9 + 156) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l9 + 152) & 0xFFFFFFFF), $l3);
B251:
namespace\__storeF64((($l3 + $l0) & 0xFFFFFFFF), $l17);
B216:
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 1;
}
B150:
$l12 = (($l15 * 584) & 0xFFFFFFFF);
$l0 = ($l6 + $l12) & 0xFFFFFFFF;
$l17 = (namespace\__loadF64($l0 + 552));
$l19 = (namespace\__loadF64($l0 + 520));
if (((namespace\__loadI328U($l0 + 577)))) { goto B287; }
$l11 = 0;
goto B286;
B287:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l0 = ($l10 & 0xFFFFFFFF);
$l9 = ($l0 + 4294967295) & 0xFFFFFFFF;
$l2 = ((($l0 << (3 & 31)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = $l9;
$l10 = $l7;
if ((($l10 === -1))) { goto B285; }
if ((((namespace\__loadI64($l1 + 2568)) !== 0))) { goto B306; }
namespace\__store24($l8 + 8, 0, $l14, $l6);
F960::run(($l8 + 8) & 0xFFFFFFFF, $l14, $l14, 1759813029);
$l6 = (namespace\__loadI32($l8 + 8));
$l14 = (namespace\__loadI64($l8 + 16));
namespace\__store24($l1 + 2552, (namespace\__loadI64($l8 + 24)), $l14, $l6);
B306:
$l0 = ($l6 + $l12) & 0xFFFFFFFF;
$l18 = ($l0 + 112) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64($l18));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B81; }
$l20 = ($l0 + 104) & 0xFFFFFFFF;
$l9 = (namespace\__loadI32($l20));
$l21 = ($l0 + 120) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l21)) !== 0))) { goto B334; }
namespace\__store24($l8 + 8, 0, $l7, $l9);
F764::run(($l8 + 8) & 0xFFFFFFFF, $l7, $l7, 1759813029);
$l9 = (namespace\__loadI32($l8 + 8));
$l7 = (namespace\__loadI64($l8 + 16));
namespace\__storeI64($l21, (namespace\__loadI64($l8 + 24)));
namespace\__storeI64($l18, $l7);
namespace\__storeI32((($l0 + 108) & 0xFFFFFFFF), 0);
namespace\__storeI32($l20, $l9);
B334:
namespace\__storeF64((($l9 + $l2) & 0xFFFFFFFF), $l17);
$t111 = namespace\__loadI64((($l0 + 184) & 0xFFFFFFFF));
if ((!(($l10 ^ \PHP_INT_MIN) < ($t111 ^ \PHP_INT_MIN)))) { goto B355; }
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l9 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
if (((namespace\__loadI328U((((namespace\__loadI32((($l0 + 176) & 0xFFFFFFFF))) + $l3) & 0xFFFFFFFF))))) { continue 1; }
B355:
break;
}
$t116 = namespace\__loadI64((($l0 + 136) & 0xFFFFFFFF));
if ((!(($l10 ^ \PHP_INT_MIN) < ($t116 ^ \PHP_INT_MIN)))) { goto B80; }
$t119 = namespace\__loadF64((((namespace\__loadI32((($l0 + 128) & 0xFFFFFFFF))) + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $l19 + ($l17 + $t119);
continue 1;
}
B286:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l11 & 0xFFFFFFFF);
$l2 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = $l9;
$l7 = $l11;
if ((($l10 === $l7))) { goto B285; }
if ((((namespace\__loadI64($l1 + 2568)) !== 0))) { goto B388; }
namespace\__store24($l8 + 8, 0, $l14, $l6);
F960::run(($l8 + 8) & 0xFFFFFFFF, $l14, $l14, 1759813029);
$l6 = (namespace\__loadI32($l8 + 8));
$l14 = (namespace\__loadI64($l8 + 16));
namespace\__store24($l1 + 2552, (namespace\__loadI64($l8 + 24)), $l14, $l6);
B388:
$l0 = ($l6 + $l12) & 0xFFFFFFFF;
$l18 = ($l0 + 112) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64($l18));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B79; }
$l20 = ($l0 + 104) & 0xFFFFFFFF;
$l9 = (namespace\__loadI32($l20));
$l21 = ($l0 + 120) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l21)) !== 0))) { goto B416; }
namespace\__store24($l8 + 8, 0, $l11, $l9);
F764::run(($l8 + 8) & 0xFFFFFFFF, $l11, $l11, 1759813029);
$l9 = (namespace\__loadI32($l8 + 8));
$l11 = (namespace\__loadI64($l8 + 16));
namespace\__storeI64($l21, (namespace\__loadI64($l8 + 24)));
namespace\__storeI64($l18, $l11);
namespace\__storeI32((($l0 + 108) & 0xFFFFFFFF), 0);
namespace\__storeI32($l20, $l9);
B416:
namespace\__storeF64((($l9 + $l2) & 0xFFFFFFFF), $l17);
$t134 = namespace\__loadI64((($l0 + 184) & 0xFFFFFFFF));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t134 ^ \PHP_INT_MIN)))) { goto B437; }
$l11 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l9 = ($l3 + 1) & 0xFFFFFFFF;
if (((namespace\__loadI328U((((namespace\__loadI32((($l0 + 176) & 0xFFFFFFFF))) + $l3) & 0xFFFFFFFF))))) { continue 1; }
B437:
break;
}
$l11 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$t139 = namespace\__loadI64((($l0 + 136) & 0xFFFFFFFF));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t139 ^ \PHP_INT_MIN)))) { goto B78; }
$t142 = namespace\__loadF64((((namespace\__loadI32((($l0 + 128) & 0xFFFFFFFF))) + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $l19 + ($l17 + $t142);
continue 1;
}
B285:
$l3 = (($l15 * 584) & 0xFFFFFFFF);
$t143 = namespace\__loadF64((((($l6 + $l3) & 0xFFFFFFFF) + 536) & 0xFFFFFFFF));
$l17 = $l16 * $t143;
$l4 = (namespace\__loadI64($l1 + 2568));
if ((($l4 !== 0))) { goto B464; }
namespace\__store24($l8 + 8, 0, $l14, $l6);
F960::run(($l8 + 8) & 0xFFFFFFFF, $l14, $l14, 1759813029);
$l6 = (namespace\__loadI32($l8 + 8));
$l14 = (namespace\__loadI64($l8 + 16));
$l4 = (namespace\__loadI64($l8 + 24));
namespace\__store24($l1 + 2552, $l4, $l14, $l6);
B464:
$l0 = ($l6 + $l3) & 0xFFFFFFFF;
namespace\__storeF64((($l0 + 496) & 0xFFFFFFFF), $l13);
namespace\__storeF64((($l0 + 536) & 0xFFFFFFFF), $l17);
$l11 = (namespace\__loadI64((($l0 + 328) & 0xFFFFFFFF)));
$l0 = 16;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l7))) { goto B91; }
$l2 = ($l6 + $l3) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64((($l2 + 328) & 0xFFFFFFFF)));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B77; }
$l9 = (namespace\__loadI32((($l2 + 320) & 0xFFFFFFFF)));
$l17 = (namespace\__loadF64((((($l9 + $l0) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF)));
if ((($l4 !== 0))) { goto B505; }
namespace\__store24($l8 + 8, 0, $l14, $l6);
F960::run(($l8 + 8) & 0xFFFFFFFF, $l14, $l14, 1759813029);
$l6 = (namespace\__loadI32($l8 + 8));
$l14 = (namespace\__loadI64($l8 + 16));
$l4 = (namespace\__loadI64($l8 + 24));
namespace\__store24($l1 + 2552, $l4, $l14, $l6);
$l2 = ($l6 + $l3) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64((($l2 + 328) & 0xFFFFFFFF)));
$l9 = (namespace\__loadI32((($l2 + 320) & 0xFFFFFFFF)));
B505:
if ((!(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B76; }
$l17 = $l16 * $l17;
$l2 = ($l6 + $l3) & 0xFFFFFFFF;
$l12 = ($l2 + 336) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l12)) !== 0))) { goto B532; }
namespace\__store24($l8 + 8, 0, $l10, $l9);
F767::run(($l8 + 8) & 0xFFFFFFFF, $l10, $l10, 1759813029);
$l9 = (namespace\__loadI32($l8 + 8));
$l10 = (namespace\__loadI64($l8 + 16));
namespace\__storeI64($l12, (namespace\__loadI64($l8 + 24)));
namespace\__storeI64((($l2 + 328) & 0xFFFFFFFF), $l10);
namespace\__storeI32((($l2 + 324) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l2 + 320) & 0xFFFFFFFF), $l9);
B532:
namespace\__storeF64((((($l9 + $l0) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF), $l17);
$l18 = ($l2 + 328) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64($l18));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B75; }
$l20 = ($l2 + 320) & 0xFFFFFFFF;
$l9 = (namespace\__loadI32($l20));
$t170 = namespace\__loadF64((($l9 + $l0) & 0xFFFFFFFF));
$l17 = $l16 * $t170;
if ((((namespace\__loadI64($l12)) !== 0))) { goto B564; }
namespace\__store24($l8 + 8, 0, $l10, $l9);
F767::run(($l8 + 8) & 0xFFFFFFFF, $l10, $l10, 1759813029);
$l9 = (namespace\__loadI32($l8 + 8));
$l10 = (namespace\__loadI64($l8 + 16));
namespace\__storeI64($l12, (namespace\__loadI64($l8 + 24)));
namespace\__storeI64($l18, $l10);
namespace\__storeI32((($l2 + 324) & 0xFFFFFFFF), 0);
namespace\__storeI32($l20, $l9);
B564:
namespace\__storeF64((($l9 + $l0) & 0xFFFFFFFF), $l17);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l0 = ($l0 + 80) & 0xFFFFFFFF;
continue 1;
}
B91:
$__bloodpdfEngineG0 = ($l8 + 32) & 0xFFFFFFFF;
$s0 = $l5;
return $s0;
B85:
namespace\f48(1253297486, 120);
namespace\__trap();
B84:
namespace\f48(879906514, 67);
namespace\__trap();
B83:
namespace\f48(879906514, 58);
namespace\__trap();
B82:
namespace\f48(879906514, 84);
namespace\__trap();
B81:
namespace\f48(879906514, 134);
namespace\__trap();
B80:
namespace\f48(879906514, 169);
namespace\__trap();
B79:
namespace\f48(879906514, 185);
namespace\__trap();
B78:
namespace\f48(879906514, 219);
namespace\__trap();
B77:
namespace\f48(879906514, 268);
namespace\__trap();
B76:
namespace\f48(879906514, 257);
namespace\__trap();
B75:
namespace\f48(879906514, 289);
namespace\__trap();
}
}

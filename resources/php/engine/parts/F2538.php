<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2538 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if ((!(($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B19; }
$l6 = (\is_int($v64 = $l3 - $l2) ? $v64 : namespace\__sub64($l3, $l2));
F2559::run($l0, $l6);
$l7 = 0;
$t1 = namespace\__loadI32($l0 + 600);
$t2 = namespace\__loadI32($l0 + 604);
$l8 = ((int)(($t1 !== 0))) & ((int)(($t2 === 0)));
if (($l8)) { goto B25; }
if (((namespace\__loadI32($l0 + 612)))) { goto B25; }
$l7 = (F2555::run($l0));
B25:
$l9 = (F2543::run($l0));
$t8 = namespace\__loadI64($l0 + 304);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN)))) { goto B48; }
$l10 = $l7 & 255;
if ((($l10 !== 0))) { goto B52; }
$l9 = (namespace\__loadI32((((namespace\__loadI32($l0 + 296)) + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l9 === 4294967295))) { goto B52; }
$t14 = namespace\__loadI64($l0 + 280);
$l11 = $l9;
if ((!(($l11 ^ \PHP_INT_MIN) < ($t14 ^ \PHP_INT_MIN)))) { goto B47; }
$l12 = ((namespace\__loadI32($l0 + 272)) + ((($l9 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l12 + 26) & 0xFFFFFFFF))) !== 2))) { goto B52; }
$l13 = (namespace\__loadI6432U($l12 + 16));
$t20 = namespace\__loadI6432U($l12 + 12);
$l14 = (\is_int($v64 = $l13 + $t20) ? $v64 : namespace\__add64($l13, $t20));
$t21 = namespace\__loadI64($l0 + 376);
if ((($l14 !== $t21))) { goto B52; }
$l8 = ($l0 + 368) & 0xFFFFFFFF;
if (((($l4 & 1) === 0))) { goto B78; }
F2557::run($l1, $l2, $l3, 0, $l8);
goto B39;
B78:
$l7 = (namespace\__loadI64($l1 + 16));
$t25 = namespace\__loadI64($l1 + 8);
$l4 = (int)(($l7 < -6917529027641081856));
$l7 = ($l4) ? (((($l7 >> 56) & 255)) & 31) : $t25;
if ((!(($l7 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B40; }
namespace\f48(827890246, 104);
namespace\__trap();
B52:
$l9 = ($l0 + 368) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64($l0 + 376));
if (($l4 & 1)) { goto B97; }
$l13 = (namespace\__loadI64($l1 + 16));
$t30 = namespace\__loadI64($l1 + 8);
$l4 = (int)(($l13 < -6917529027641081856));
$l13 = ($l4) ? (((($l13 >> 56) & 255)) & 31) : $t30;
if ((!(($l13 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B46; }
namespace\f48(827890246, 148);
namespace\__trap();
B97:
F2557::run($l1, $l2, $l3, 0, $l9);
goto B45;
B48:
namespace\f48(827890246, 42);
namespace\__trap();
B47:
namespace\f48(827890246, 58);
namespace\__trap();
B46:
$t32 = namespace\__loadI32($l1);
$l4 = ($l4) ? $l1 : $t32;
$l1 = ($l4 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t33 = namespace\__loadI328S($l1);
if (((($t33 >= 0x80000000 ? $t33 - 0x100000000 : $t33) <= namespace\__s32(4294967231)))) { goto B44; }
if ((($l3 === $l13))) { goto B125; }
$t36 = namespace\__loadI328S((($l4 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t36 >= 0x80000000 ? $t36 - 0x100000000 : $t36) <= namespace\__s32(4294967231)))) { goto B43; }
B125:
namespace\f98($l9, $l1, $l6);
B45:
$l3 = (namespace\__loadI64($l0 + 376));
$l2 = (\is_int($v64 = $l3 - $l11) ? $v64 : namespace\__sub64($l3, $l11));
if (((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B42; }
if ((($l2 === 0))) { goto B19; }
if ((((namespace\__loadI32($l0 + 612)) === 0))) { goto B141; }
if ((!(($l11 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B19; }
namespace\__storeI64($l0 + 376, $l11);
goto B19;
B141:
if ((($l10 !== 1))) { goto B150; }
$l12 = (((($l7 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l3 = ((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? 0 : $l2;
$t45 = namespace\__loadI32($l9);
$l9 = ($l11 & 0xFFFFFFFF);
$l1 = ($t45 + $l9) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B150; }
if ((($l3 === 0))) { goto B41; }
$l4 = ((namespace\__loadI328U($l1)) + 4294967287) & 0xFFFFFFFF;
if ((($l4 > 23))) { goto B165; }
if ((((1 << ($l4 & 31)) & 0xFFFFFFFF) & 8388635)) { goto B164; }
B165:
$t51 = F2556::run($l0, $l12, 2, 0, 0, $l9, ($l2 & 0xFFFFFFFF));
goto B19;
B164:
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
B150:
$t52 = F2547::run($l0, 2, 0, $l8, ($l11 & 0xFFFFFFFF), ($l2 & 0xFFFFFFFF));
goto B19;
B44:
namespace\f52(827890246, 148);
namespace\__trap();
B43:
namespace\f52(827890246, 148);
namespace\__trap();
B42:
namespace\f45(827890246, 157);
namespace\__trap();
B41:
namespace\f48(974986058, 12);
namespace\__trap();
B40:
$t53 = namespace\__loadI32($l1);
$l4 = ($l4) ? $l1 : $t53;
$l1 = ($l4 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t54 = namespace\__loadI328S($l1);
if (((($t54 >= 0x80000000 ? $t54 - 0x100000000 : $t54) <= namespace\__s32(4294967231)))) { goto B18; }
if ((($l3 === $l7))) { goto B202; }
$t57 = namespace\__loadI328S((($l4 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t57 >= 0x80000000 ? $t57 - 0x100000000 : $t57) <= namespace\__s32(4294967231)))) { goto B17; }
B202:
namespace\f98($l8, $l1, $l6);
B39:
$l3 = (namespace\__loadI64($l0 + 376));
$l2 = (\is_int($v64 = $l3 - $l14) ? $v64 : namespace\__sub64($l3, $l14));
if (((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B16; }
$l3 = (\is_int($v64 = $l13 + $l2) ? $v64 : namespace\__add64($l13, $l2));
if (((($l3 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B15; }
$l2 = (namespace\__loadI64($l0 + 280));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B14; }
$l1 = (namespace\__loadI32($l0 + 272));
$l4 = ($l3 & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 288)) !== 0))) { goto B226; }
namespace\__store24($l5 + 8, 0, $l2, $l1);
F728::run(($l5 + 8) & 0xFFFFFFFF, $l2, $l2, 1655780493);
$l1 = (namespace\__loadI32($l5 + 8));
$l3 = (namespace\__loadI64($l5 + 16));
namespace\__store24($l0 + 272, (namespace\__loadI64($l5 + 24)), $l3, $l1);
B226:
namespace\__storeI32((((($l1 + ((($l9 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF), $l4);
B19:
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
return;
B18:
namespace\f52(827890246, 104);
namespace\__trap();
B17:
namespace\f52(827890246, 104);
namespace\__trap();
B16:
namespace\f45(827890246, 113);
namespace\__trap();
B15:
namespace\f45(827890246, 126);
namespace\__trap();
B14:
namespace\f48(827890246, 119);
namespace\__trap();
}
}

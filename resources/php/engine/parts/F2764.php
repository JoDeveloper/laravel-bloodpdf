<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2764 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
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
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B36; }
F2767::run(($l4 + 24) & 0xFFFFFFFF, $l2, $l3);
$l5 = (namespace\__loadI64($l4 + 24));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B36; }
$l6 = (namespace\__loadI64($l4 + 32));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B36; }
$l7 = 0;
namespace\__storeI64($l4 + 72, 0);
$l8 = ($l6 & 0xFFFFFFFF);
$l9 = ($l0 + $l8) & 0xFFFFFFFF;
$l10 = ($l5 & 0xFFFFFFFF);
$l11 = ($l0 + $l10) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l1 - $l3) ? $v64 : namespace\__sub64($l1, $l3));
$l13 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l14 = (namespace\__loadI328U((($l2 + $l8) & 0xFFFFFFFF)));
$l15 = (namespace\__loadI328U((($l2 + $l10) & 0xFFFFFFFF)));
if ((!((126 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B62; }
$l16 = (\is_int($v64 = $l12 + -127) ? $v64 : namespace\__add64($l12, -127));
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l16 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B62; }
F2768::run($l4, $l11, $l13, $l9, $l13, $l7, $l13, $l15, $l14);
$l7 = (namespace\__loadI64($l4));
$l5 = (namespace\__loadI64($l4 + 8));
$l17 = (namespace\__loadI64($l4 + 16));
if (((($l5 | $l17) === 0))) { goto B62; }
$l18 = (int)(($l5 === 0));
$l6 = ($l18) ? 0 : $l17;
$l5 = ($l18) ? $l17 : $l5;
$l19 = (\is_int($v64 = $l7 + 64) ? $v64 : namespace\__add64($l7, 64));
$l17 = ($l18) ? $l19 : $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B88; }
$l6 = namespace\__add64($l17, (namespace\__ctz64($l5)));
if (((($l12 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B93; }
if (((F2770::run($l0, $l1, $l6, $l2, $l3)) & 1)) { goto B61; }
if (((F2771::run($l0, $l1, $l6, $l2, $l3, ($l4 + 72) & 0xFFFFFFFF)) & 1)) { goto B60; }
B93:
$l5 = ((\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1))) & $l5;
if ((($l5 !== 0))) { continue 1; }
break;
}
$l6 = 0;
$l5 = $l20;
$l17 = $l19;
if ((($l20 !== 0))) { continue 1; }
B88:
break;
}
$l7 = (\is_int($v64 = $l7 + 128) ? $v64 : namespace\__add64($l7, 128));
continue 1;
}
B62:
$l21 = ($l7 & 0xFFFFFFFF);
$l18 = ($l0 + (($l10 + $l21) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l8 = ($l0 + (($l8 + $l21) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((namespace\__ltu64(31, ((\is_int($v64 = $l13 - $l7) ? $v64 : namespace\__sub64($l13, $l7)))))) { goto B126; }
$l15 = $l15 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l12 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B36; }
if ((((namespace\__loadI328U($l18)) !== $l15))) { goto B134; }
if ((((namespace\__loadI328U($l8)) !== ($l14 & 255)))) { goto B134; }
if (((((F2770::run($l0, $l1, $l7, $l2, $l3)) & 1) === 0))) { goto B141; }
$l1 = $l7;
goto B36;
B141:
if (((((F2771::run($l0, $l1, $l7, $l2, $l3, ($l4 + 72) & 0xFFFFFFFF)) & 1) === 0))) { goto B134; }
$l6 = $l7;
goto B60;
B134:
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
}
B126:
F2769::run(($l4 + 40) & 0xFFFFFFFF, $l11, $l13, $l9, $l13, $l7, $l15, $l14);
$l10 = (namespace\__loadI328U($l4 + 71));
$l21 = (namespace\__loadI328U($l4 + 70));
$l22 = (namespace\__loadI328U($l4 + 69));
$l23 = (namespace\__loadI328U($l4 + 68));
$l24 = (namespace\__loadI328U($l4 + 67));
$l25 = (namespace\__loadI328U($l4 + 66));
$l26 = (namespace\__loadI328U($l4 + 65));
$l27 = (namespace\__loadI328U($l4 + 64));
$l28 = (namespace\__loadI328U($l4 + 63));
$l29 = (namespace\__loadI328U($l4 + 62));
$l30 = (namespace\__loadI328U($l4 + 61));
$l31 = (namespace\__loadI328U($l4 + 60));
$l32 = (namespace\__loadI328U($l4 + 59));
$l33 = (namespace\__loadI328U($l4 + 58));
$l34 = (namespace\__loadI328U($l4 + 57));
$l35 = (namespace\__loadI328U($l4 + 56));
$t47 = namespace\__loadI328U($l4 + 40);
$t48 = namespace\__loadI328U($l4 + 41);
$t49 = namespace\__loadI328U($l4 + 42);
$t50 = namespace\__loadI328U($l4 + 43);
$t51 = namespace\__loadI328U($l4 + 44);
$t52 = namespace\__loadI328U($l4 + 45);
$t53 = namespace\__loadI328U($l4 + 46);
$t54 = namespace\__loadI328U($l4 + 47);
$t55 = namespace\__loadI328U($l4 + 48);
$t56 = namespace\__loadI328U($l4 + 49);
$t57 = namespace\__loadI328U($l4 + 50);
$t58 = namespace\__loadI328U($l4 + 51);
$t59 = namespace\__loadI328U($l4 + 52);
$t60 = namespace\__loadI328U($l4 + 53);
$t61 = namespace\__loadI328U($l4 + 54);
$t62 = namespace\__loadI328U($l4 + 55);
$t63 = namespace\f584((0 - ($t47 & 1)) & 0xFFFFFFFF, (0 - ($t48 & 1)) & 0xFFFFFFFF, (0 - ($t49 & 1)) & 0xFFFFFFFF, (0 - ($t50 & 1)) & 0xFFFFFFFF, (0 - ($t51 & 1)) & 0xFFFFFFFF, (0 - ($t52 & 1)) & 0xFFFFFFFF, (0 - ($t53 & 1)) & 0xFFFFFFFF, (0 - ($t54 & 1)) & 0xFFFFFFFF, (0 - ($t55 & 1)) & 0xFFFFFFFF, (0 - ($t56 & 1)) & 0xFFFFFFFF, (0 - ($t57 & 1)) & 0xFFFFFFFF, (0 - ($t58 & 1)) & 0xFFFFFFFF, (0 - ($t59 & 1)) & 0xFFFFFFFF, (0 - ($t60 & 1)) & 0xFFFFFFFF, (0 - ($t61 & 1)) & 0xFFFFFFFF, (0 - ($t62 & 1)) & 0xFFFFFFFF);
$t64 = namespace\f584((0 - ($l35 & 1)) & 0xFFFFFFFF, (0 - ($l34 & 1)) & 0xFFFFFFFF, (0 - ($l33 & 1)) & 0xFFFFFFFF, (0 - ($l32 & 1)) & 0xFFFFFFFF, (0 - ($l31 & 1)) & 0xFFFFFFFF, (0 - ($l30 & 1)) & 0xFFFFFFFF, (0 - ($l29 & 1)) & 0xFFFFFFFF, (0 - ($l28 & 1)) & 0xFFFFFFFF, (0 - ($l27 & 1)) & 0xFFFFFFFF, (0 - ($l26 & 1)) & 0xFFFFFFFF, (0 - ($l25 & 1)) & 0xFFFFFFFF, (0 - ($l24 & 1)) & 0xFFFFFFFF, (0 - ($l23 & 1)) & 0xFFFFFFFF, (0 - ($l22 & 1)) & 0xFFFFFFFF, (0 - ($l21 & 1)) & 0xFFFFFFFF, (0 - ($l10 & 1)) & 0xFFFFFFFF);
$l5 = ($t63 | (($t64 << (16 & 31)) & 0xFFFFFFFF));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B212; }
$l6 = namespace\__add64((namespace\__ctz64($l5)), $l7);
if (((($l12 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B217; }
if (((F2770::run($l0, $l1, $l6, $l2, $l3)) & 1)) { goto B61; }
if (((F2771::run($l0, $l1, $l6, $l2, $l3, ($l4 + 72) & 0xFFFFFFFF)) & 1)) { goto B60; }
B217:
$l5 = ((\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1))) & $l5;
continue 1;
}
B212:
$l18 = ($l18 + 32) & 0xFFFFFFFF;
$l8 = ($l8 + 32) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 32) ? $v64 : namespace\__add64($l7, 32));
continue 1;
}
B61:
$l1 = $l6;
goto B36;
B60:
$l5 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$t71 = F2772::run(($l0 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l1 - $l5) ? $v64 : namespace\__sub64($l1, $l5)), $l2, $l3);
$l1 = (\is_int($v64 = $t71 + $l5) ? $v64 : namespace\__add64($t71, $l5));
B36:
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
return $l1;
}
}

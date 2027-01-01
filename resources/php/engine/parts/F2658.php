<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2658 {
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
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B22; }
F2661::run(($l4 + 24) & 0xFFFFFFFF, $l2, $l3);
$l5 = (namespace\__loadI64($l4 + 24));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B22; }
$l6 = (namespace\__loadI64($l4 + 32));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B22; }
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
if ((!((126 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B48; }
$l16 = (\is_int($v64 = $l12 + -127) ? $v64 : namespace\__add64($l12, -127));
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l16 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B48; }
F2662::run($l4, $l11, $l13, $l9, $l13, $l7, $l13, $l15, $l14);
$l7 = (namespace\__loadI64($l4));
$l5 = (namespace\__loadI64($l4 + 8));
$l17 = (namespace\__loadI64($l4 + 16));
if (((($l5 | $l17) === 0))) { goto B48; }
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
if ((($l5 === 0))) { goto B74; }
$l6 = namespace\__add64($l17, (namespace\__ctz64($l5)));
if (((($l12 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B79; }
if (((F2664::run($l0, $l1, $l6, $l2, $l3)) & 1)) { goto B47; }
if (((F2665::run($l0, $l1, $l6, $l2, $l3, ($l4 + 72) & 0xFFFFFFFF)) & 1)) { goto B46; }
B79:
$l5 = ((\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1))) & $l5;
if ((($l5 !== 0))) { continue 1; }
break;
}
$l6 = 0;
$l5 = $l20;
$l17 = $l19;
if ((($l20 !== 0))) { continue 1; }
B74:
break;
}
$l7 = (\is_int($v64 = $l7 + 128) ? $v64 : namespace\__add64($l7, 128));
continue 1;
}
B48:
$l21 = ($l7 & 0xFFFFFFFF);
$l18 = ($l0 + (($l10 + $l21) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l8 = ($l0 + (($l8 + $l21) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((namespace\__ltu64(31, ((\is_int($v64 = $l13 - $l7) ? $v64 : namespace\__sub64($l13, $l7)))))) { goto B112; }
$l15 = $l15 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l12 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B22; }
if ((((namespace\__loadI328U($l18)) !== $l15))) { goto B120; }
if ((((namespace\__loadI328U($l8)) !== ($l14 & 255)))) { goto B120; }
if (((((F2664::run($l0, $l1, $l7, $l2, $l3)) & 1) === 0))) { goto B127; }
$l1 = $l7;
goto B22;
B127:
if (((((F2665::run($l0, $l1, $l7, $l2, $l3, ($l4 + 72) & 0xFFFFFFFF)) & 1) === 0))) { goto B120; }
$l6 = $l7;
goto B46;
B120:
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
}
B112:
F2663::run(($l4 + 40) & 0xFFFFFFFF, $l11, $l13, $l9, $l13, $l7, $l15, $l14);
$t31 = namespace\__loadI328U($l4 + 56);
$t32 = namespace\__loadI328U($l4 + 57);
$t33 = namespace\__loadI328U($l4 + 59);
$t34 = namespace\__loadI328U($l4 + 58);
$t35 = namespace\__loadI328U($l4 + 60);
$t36 = namespace\__loadI328U($l4 + 61);
$t37 = namespace\__loadI328U($l4 + 63);
$t38 = namespace\__loadI328U($l4 + 62);
$t39 = namespace\__loadI328U($l4 + 68);
$t40 = namespace\__loadI328U($l4 + 69);
$t41 = namespace\__loadI328U($l4 + 71);
$t42 = namespace\__loadI328U($l4 + 70);
$t43 = namespace\__loadI328U($l4 + 64);
$t44 = namespace\__loadI328U($l4 + 65);
$t45 = namespace\__loadI328U($l4 + 67);
$t46 = namespace\__loadI328U($l4 + 66);
$t47 = namespace\__loadI328U($l4 + 40);
$t48 = namespace\__loadI328U($l4 + 41);
$t49 = namespace\__loadI328U($l4 + 43);
$t50 = namespace\__loadI328U($l4 + 42);
$t51 = namespace\__loadI328U($l4 + 44);
$t52 = namespace\__loadI328U($l4 + 45);
$t53 = namespace\__loadI328U($l4 + 47);
$t54 = namespace\__loadI328U($l4 + 46);
$t55 = namespace\__loadI328U($l4 + 52);
$t56 = namespace\__loadI328U($l4 + 53);
$t57 = namespace\__loadI328U($l4 + 55);
$t58 = namespace\__loadI328U($l4 + 54);
$t59 = namespace\__loadI328U($l4 + 48);
$t60 = namespace\__loadI328U($l4 + 49);
$t61 = namespace\__loadI328U($l4 + 51);
$t62 = namespace\__loadI328U($l4 + 50);
$l5 = ((((((((((($t31 & 1) | (($t32 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t33 << (3 & 31)) & 0xFFFFFFFF) | ((($t34 & 1) << (2 & 31)) & 0xFFFFFFFF))) & 15) | (((((($t35 & 1) | (($t36 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t37 << (3 & 31)) & 0xFFFFFFFF) | ((($t38 & 1) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) & 255) | ((((((($t39 & 1) | (($t40 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t41 << (3 & 31)) & 0xFFFFFFFF) | ((($t42 & 1) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((($t43 & 1) | (($t44 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t45 << (3 & 31)) & 0xFFFFFFFF) | ((($t46 & 1) << (2 & 31)) & 0xFFFFFFFF))) & 15) << (8 & 31)) & 0xFFFFFFFF)))) & 65535) << (16 & 63)) | (((((((((($t47 & 1) | (($t48 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t49 << (3 & 31)) & 0xFFFFFFFF) | ((($t50 & 1) << (2 & 31)) & 0xFFFFFFFF))) & 15) | (((((($t51 & 1) | (($t52 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t53 << (3 & 31)) & 0xFFFFFFFF) | ((($t54 & 1) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) & 255) | ((((((($t55 & 1) | (($t56 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t57 << (3 & 31)) & 0xFFFFFFFF) | ((($t58 & 1) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((($t59 & 1) | (($t60 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t61 << (3 & 31)) & 0xFFFFFFFF) | ((($t62 & 1) << (2 & 31)) & 0xFFFFFFFF))) & 15) << (8 & 31)) & 0xFFFFFFFF)))) & 65535);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B180; }
$l6 = namespace\__add64((namespace\__ctz64($l5)), $l7);
if (((($l12 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B185; }
if (((F2664::run($l0, $l1, $l6, $l2, $l3)) & 1)) { goto B47; }
if (((F2665::run($l0, $l1, $l6, $l2, $l3, ($l4 + 72) & 0xFFFFFFFF)) & 1)) { goto B46; }
B185:
$l5 = ((\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1))) & $l5;
continue 1;
}
B180:
$l18 = ($l18 + 32) & 0xFFFFFFFF;
$l8 = ($l8 + 32) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 32) ? $v64 : namespace\__add64($l7, 32));
continue 1;
}
B47:
$l1 = $l6;
goto B22;
B46:
$l5 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$t69 = F2666::run(($l0 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l1 - $l5) ? $v64 : namespace\__sub64($l1, $l5)), $l2, $l3);
$l1 = (\is_int($v64 = $t69 + $l5) ? $v64 : namespace\__add64($t69, $l5));
B22:
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
return $l1;
}
}

<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F993 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = (namespace\__loadI64($l2 + 40));
$l8 = $l7;
$l9 = 0;
$l10 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = ($l9 & 0xFFFFFFFF);
$l12 = (($l11 * 112) & 0xFFFFFFFF);
$l13 = ($l3 + ((((((\is_int($v64 = $l5 + $l9) ? $v64 : namespace\__add64($l5, $l9))) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l2 + 48));
$l15 = (namespace\__loadI32($l2 + 32));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l9))) { goto B38; }
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B28; }
$l16 = (namespace\__loadF64((((($l15 + $l12) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
if (((((int)(($l10 > (0.0)))) === 0))) { goto B47; }
if ((($l14 !== 0))) { goto B50; }
namespace\__store24($l6 + 8, 0, $l8, $l15);
namespace\f528(($l6 + 8) & 0xFFFFFFFF, $l8, $l8, 2000757319);
$l15 = (namespace\__loadI32($l6 + 8));
$l8 = (namespace\__loadI64($l6 + 16));
$l14 = (namespace\__loadI64($l6 + 24));
namespace\__store24($l2 + 32, $l14, $l8, $l15);
B50:
F580::run($l0, ($l15 + $l12) & 0xFFFFFFFF, 0.0, $l10);
B47:
$l17 = (\is_int($v64 = $l5 + $l9) ? $v64 : namespace\__add64($l5, $l9));
if (((($l17 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B27; }
if ((!(($l17 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B75; }
$l18 = (namespace\__loadF64($l13));
if (((((int)(($l18 <= (0.0001)))) === 0))) { goto B74; }
B75:
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l12 = ($l12 + 112) & 0xFFFFFFFF;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$l13 = ($l13 + 8) & 0xFFFFFFFF;
continue 1;
B74:
break;
}
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B26; }
$l12 = (($l11 * 112) & 0xFFFFFFFF);
$t16 = namespace\__loadF64((($l15 + $l12) & 0xFFFFFFFF) + 24);
$l19 = $l18 + $t16;
if ((((namespace\__loadI64($l2 + 48)) !== 0))) { goto B96; }
namespace\__store24($l6 + 8, 0, $l8, $l15);
namespace\f528(($l6 + 8) & 0xFFFFFFFF, $l8, $l8, 2000757319);
$l15 = (namespace\__loadI32($l6 + 8));
$l17 = (namespace\__loadI64($l6 + 16));
namespace\__store24($l2 + 32, (namespace\__loadI64($l6 + 24)), $l17, $l15);
B96:
namespace\__storeF64((($l15 + $l12) & 0xFFFFFFFF) + 24, $l19);
$l11 = (namespace\__loadI32($l2 + 32));
$l13 = ($l11 + $l12) & 0xFFFFFFFF;
$l17 = (namespace\__loadI64($l13 + 40));
if (((((int)(($l17 === 0))) === 0))) { goto B117; }
$l12 = 1299584;
goto B116;
B117:
$l12 = (namespace\__loadI32($l13 + 32));
if ((((namespace\__loadI64($l13 + 48)) !== 0))) { goto B116; }
namespace\__store24($l6 + 8, 0, $l17, $l12);
namespace\f528(($l6 + 8) & 0xFFFFFFFF, $l17, $l17, 2000757319);
$l12 = (namespace\__loadI32($l6 + 8));
$l8 = (namespace\__loadI64($l6 + 16));
namespace\__store24($l13 + 32, (namespace\__loadI64($l6 + 24)), $l8, $l12);
B116:
$l20 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === 0))) { goto B149; }
if (((namespace\__loadI328U((($l12 + 107) & 0xFFFFFFFF))) & 4)) { goto B154; }
$t34 = namespace\__loadI64($l0 + 736);
$l13 = (namespace\__loadI32((($l12 + 84) & 0xFFFFFFFF)));
if ((!(($l13 ^ \PHP_INT_MIN) < ($t34 ^ \PHP_INT_MIN)))) { goto B25; }
$t38 = namespace\__loadI328U((((namespace\__loadI32($l0 + 728)) + ((($l13 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3082);
F1817::run($l0, $l1, $l12, $t38, $l18);
B154:
$l17 = (\is_int($v64 = $l17 + -1) ? $v64 : namespace\__add64($l17, -1));
$l12 = ($l12 + 112) & 0xFFFFFFFF;
continue 1;
}
B149:
$l16 = ($l10 + $l16) + (0.5);
$l21 = (namespace\__loadI64($l2 + 48));
$l22 = (namespace\__loadI64($l2 + 40));
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l9))) { goto B178; }
if ((!(($l8 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B24; }
$l12 = namespace\__mul32((($l8 & 0xFFFFFFFF)), 112);
$l17 = (namespace\__loadI64((($l11 + $l12) & 0xFFFFFFFF) + 40));
if ((($l21 === 0))) { goto B189; }
$l14 = $l17;
goto B188;
B189:
namespace\__store24($l6 + 8, 0, $l22, $l11);
namespace\f528(($l6 + 8) & 0xFFFFFFFF, $l22, $l22, 2000757319);
$l11 = (namespace\__loadI32($l6 + 8));
$l22 = (namespace\__loadI64($l6 + 16));
$l21 = (namespace\__loadI64($l6 + 24));
namespace\__store24($l2 + 32, $l21, $l22, $l11);
$l14 = (namespace\__loadI64((($l11 + $l12) & 0xFFFFFFFF) + 40));
B188:
if (((($l14 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B23; }
if (((((int)(($l14 === 0))) === 0))) { goto B216; }
$l12 = 1299584;
goto B215;
B216:
$l13 = ($l11 + $l12) & 0xFFFFFFFF;
$l12 = (namespace\__loadI32($l13 + 32));
if ((((namespace\__loadI64($l13 + 48)) !== 0))) { goto B215; }
namespace\__store24($l6 + 8, 0, $l14, $l12);
namespace\f528(($l6 + 8) & 0xFFFFFFFF, $l14, $l14, 2000757319);
$l12 = (namespace\__loadI32($l6 + 8));
$l14 = (namespace\__loadI64($l6 + 16));
namespace\__store24($l13 + 32, (namespace\__loadI64($l6 + 24)), $l14, $l12);
B215:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === 0))) { continue 2; }
if (((namespace\__loadI328U((($l12 + 107) & 0xFFFFFFFF))) & 4)) { goto B248; }
$t60 = namespace\__loadF64((($l12 + 8) & 0xFFFFFFFF));
$t61 = namespace\__loadF64((($l12 + 24) & 0xFFFFFFFF));
if (((((int)((($t60 + $t61) > $l16))) === 0))) { goto B248; }
$t63 = namespace\__loadI64($l0 + 736);
$l13 = (namespace\__loadI32((($l12 + 84) & 0xFFFFFFFF)));
if ((!(($l13 ^ \PHP_INT_MIN) < ($t63 ^ \PHP_INT_MIN)))) { goto B22; }
$t67 = namespace\__loadI328U((((namespace\__loadI32($l0 + 728)) + ((($l13 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3082);
F1817::run($l0, $l1, $l12, $t67, $l18);
B248:
$l17 = (\is_int($v64 = $l17 + -1) ? $v64 : namespace\__add64($l17, -1));
$l12 = ($l12 + 112) & 0xFFFFFFFF;
continue 1;
}
break;
}
B178:
$l10 = $l10 + $l18;
$l8 = (namespace\__loadI64($l2 + 40));
$l9 = $l20;
continue 1;
B38:
break;
}
$t69 = namespace\__loadF64($l2 + 24);
namespace\__storeF64($l2 + 24, $l10 + $t69);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
$s0 = $l10;
return $s0;
B28:
namespace\f48(1000378659, 11);
namespace\__trap();
B27:
namespace\f45(1000378659, 34);
namespace\__trap();
B26:
namespace\f48(1000378659, 53);
namespace\__trap();
B25:
namespace\f48(1000378659, 87);
namespace\__trap();
B24:
namespace\f48(1000378659, 115);
namespace\__trap();
B23:
namespace\f48(1000378659, 111);
namespace\__trap();
B22:
namespace\f48(1000378659, 139);
namespace\__trap();
}
}

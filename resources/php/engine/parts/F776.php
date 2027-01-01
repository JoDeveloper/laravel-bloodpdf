<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F776 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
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
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0;
$l6 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
if ((((namespace\__loadI64($l0 + 2888)) === 0))) { goto B28; }
if (((namespace\__loadI32($l0 + 3252)))) { goto B28; }
$l7 = (namespace\__loadI64($l0 + 2960));
$l8 = (namespace\__loadI64($l0 + 3192));
$l7 = ((($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l7 : $l8;
$l9 = ((($l7 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? $l1 : $l7;
$l10 = ((int)(($l2 !== 2294967296))) & ((int)((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < namespace\__s32(0))));
$l11 = ($l0 + 1896) & 0xFFFFFFFF;
$l12 = ($l0 + 2144) & 0xFFFFFFFF;
$l13 = ($l0 + 1304) & 0xFFFFFFFF;
$l14 = ($l0 + 2808) & 0xFFFFFFFF;
$l15 = ($l0 + 2616) & 0xFFFFFFFF;
$l16 = ($l1 & 0xFFFFFFFF);
$l2 = (($l16 * 920) & 0xFFFFFFFF);
$l16 = (($l16 * 248) & 0xFFFFFFFF);
$l17 = ((($l6 + 24) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l18 = ($l6 + 8) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l1))) { goto B28; }
$l7 = (namespace\__loadI64($l0 + 2648));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B27; }
$l19 = (namespace\__loadI32($l0 + 2640));
if ((((namespace\__loadI64((((($l19 + $l2) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF))) === 0))) { goto B60; }
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B66; }
namespace\__store24($l6 + 104, 0, $l7, $l19);
F601::run(($l6 + 104) & 0xFFFFFFFF, $l7, $l7, 1760136909);
$l19 = (namespace\__loadI32($l6 + 104));
$l7 = (namespace\__loadI64($l6 + 112));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l6 + 120)), $l7, $l19);
B66:
$l19 = ($l19 + $l2) & 0xFFFFFFFF;
$l20 = ($l19 + 592) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64($l20));
namespace\__storeI64($l20, 0);
$l20 = ($l19 + 600) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64($l20));
namespace\__storeI64($l20, 0);
$l19 = ($l19 + 608) & 0xFFFFFFFF;
$l21 = (namespace\__loadI64($l19));
namespace\__storeI64($l19, 0);
namespace\__storeI64($l6 + 96, $l21);
namespace\__storeI64($l6 + 88, $l8);
namespace\__storeI64($l6 + 80, $l7);
$l7 = (namespace\__loadI64($l0 + 2624));
F498::run($l14, 0);
$t21 = namespace\__loadI64($l0 + 2648);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t21 ^ \PHP_INT_MIN)))) { goto B26; }
$t23 = namespace\__loadI32($l0 + 2640);
F744::run(($l6 + 48) & 0xFFFFFFFF, ($t23 + $l2) & 0xFFFFFFFF);
F311::run($l14, ($l6 + 80) & 0xFFFFFFFF, $l13, $l12, $l11, $l15, $l3, $l4, $l5, ($l6 + 48) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l0 + 2888));
if ((($l8 === 0))) { goto B110; }
$t26 = namespace\__loadI64($l0 + 2648);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t26 ^ \PHP_INT_MIN)))) { goto B25; }
$l19 = (namespace\__loadI32($l0 + 2880));
$l20 = ((namespace\__loadI32($l0 + 2640)) + $l2) & 0xFFFFFFFF;
$l22 = (namespace\__loadF64((($l20 + 472) & 0xFFFFFFFF)));
$l23 = (namespace\__loadF64((($l20 + 464) & 0xFFFFFFFF)));
$l20 = (namespace\__loadI328U($l0 + 3277));
if ((((namespace\__loadI64($l0 + 2896)) !== 0))) { goto B128; }
namespace\__store24($l6 + 104, 0, $l8, $l19);
F746::run(($l6 + 104) & 0xFFFFFFFF, $l8, $l8, 1760136909);
$l19 = (namespace\__loadI32($l6 + 104));
$l8 = (namespace\__loadI64($l6 + 112));
namespace\__store24($l0 + 2880, (namespace\__loadI64($l6 + 120)), $l8, $l19);
B128:
$l19 = (F747::run($l0, $l19, $l23, $l22, $l14, $l3, $l20));
$l8 = (namespace\__loadI64($l0 + 2960));
if ((($l10 === 0))) { goto B153; }
if ((!(($l1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B24; }
namespace\__storeI64($l17, 0);
namespace\__storeI64($l17 + 8, 0);
namespace\__storeI32($l6 + 24, $l19);
$l19 = (namespace\__loadI32($l0 + 2952));
$l20 = ($l6 + 24) & 0xFFFFFFFF;
$l24 = 120;
if ((((namespace\__loadI64($l0 + 2968)) === 0))) { goto B152; }
goto B151;
B153:
if ((!(($l1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B23; }
namespace\__storeI64($l18, 0);
namespace\__storeI64($l18 + 8, 0);
namespace\__storeI32($l6, $l19);
$l19 = (namespace\__loadI32($l0 + 2952));
$l20 = $l6;
$l24 = 144;
if (((((int)(((namespace\__loadI64($l0 + 2968)) === 0))) === 0))) { goto B151; }
B152:
namespace\__store24($l6 + 104, 0, $l8, $l19);
F748::run(($l6 + 104) & 0xFFFFFFFF, $l8, $l8, 1760136909);
$l19 = (namespace\__loadI32($l6 + 104));
$l8 = (namespace\__loadI64($l6 + 112));
namespace\__store24($l0 + 2952, (namespace\__loadI64($l6 + 120)), $l8, $l19);
B151:
F749::run(((($l19 + $l24) & 0xFFFFFFFF) + $l16) & 0xFFFFFFFF, $l20);
B110:
F504::run($l15, $l7);
B60:
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
$l2 = ($l2 + 920) & 0xFFFFFFFF;
$l16 = ($l16 + 248) & 0xFFFFFFFF;
continue 1;
}
B28:
$__bloodpdfEngineG0 = ($l6 + 128) & 0xFFFFFFFF;
return;
B27:
namespace\f48(880068454, 31);
namespace\__trap();
B26:
namespace\f48(880068454, 69);
namespace\__trap();
B25:
namespace\f48(880068454, 87);
namespace\__trap();
B24:
namespace\f48(880068454, 111);
namespace\__trap();
B23:
namespace\f48(880068454, 121);
namespace\__trap();
}
}

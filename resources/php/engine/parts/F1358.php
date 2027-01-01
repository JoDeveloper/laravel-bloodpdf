<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1358 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = (namespace\__loadI32($l0 + 3652));
$t1 = namespace\__loadI32($l0 + 3472);
$l7 = ($l6 + $t1) & 0xFFFFFFFF;
if ((($l7 < $l6))) { goto B6; }
$l6 = ($l5 + 272) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l5 + 264, $l8);
namespace\__storeI64($l5 + 256, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l5 + 248, (namespace\__loadI64($l4)));
if ((($l8 > 0))) { goto B22; }
if ((($l8 !== -5764607523034234880))) { goto B21; }
B22:
namespace\f73(($l5 + 248) & 0xFFFFFFFF);
B21:
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l0 + 3288)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l0 + 3280)));
namespace\__storeI64($l6, (namespace\__loadI64($l0 + 3272)));
F1011::run($l6);
namespace\__storeI328($l0 + 3670, 0);
namespace\__storeI328($l0 + 3665, 0);
namespace\__storeI32($l5 + 304, $l3);
namespace\__storeI32($l5 + 300, $l2);
namespace\__storeI32($l5 + 296, $l7);
namespace\__storeI64($l5 + 308, (namespace\__loadI64($l0 + 3596)));
F526::run(($l5 + 144) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4);
if (((namespace\__loadI328U($l0 + 3670)))) { goto B47; }
if (((((namespace\__loadI328U($l0 + 3665)) & 1) === 0))) { goto B46; }
B47:
$t16 = namespace\f74(($l0 + 3488) & 0xFFFFFFFF, 72, 3394356999);
namespace\__copy($__bloodpdfEngineM, $t16, ($l5 + 248) & 0xFFFFFFFF, 72);
goto B45;
B46:
F1649::run(($l5 + 248) & 0xFFFFFFFF);
B45:
$t17 = namespace\__loadI64($l0 + 264);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t17 ^ \PHP_INT_MIN)))) { goto B5; }
$l4 = ($l5 + 112) & 0xFFFFFFFF;
$l3 = ((namespace\__loadI32($l0 + 256)) + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l4 + 16, (namespace\__loadI64((($l3 + 2592) & 0xFFFFFFFF))));
namespace\__storeI64($l4, (namespace\__loadI64((($l3 + 2576) & 0xFFFFFFFF))));
namespace\__storeI64($l4 + 8, (namespace\__loadI64((($l3 + 2584) & 0xFFFFFFFF))));
$l8 = (namespace\__loadI64($l5 + 128));
if ((($l8 > 0))) { goto B74; }
if ((($l8 !== -5764607523034234880))) { goto B73; }
B74:
namespace\f73($l4);
B73:
namespace\__storeI32($l5 + 136, $l7);
namespace\__copy($__bloodpdfEngineM, ($l5 + 8) & 0xFFFFFFFF, ($l5 + 144) & 0xFFFFFFFF, 104);
$t26 = namespace\f74(($l0 + 3464) & 0xFFFFFFFF, 136, 3394356999);
namespace\__copy($__bloodpdfEngineM, $t26, ($l5 + 8) & 0xFFFFFFFF, 136);
$__bloodpdfEngineG0 = ($l5 + 320) & 0xFFFFFFFF;
$s0 = $l7;
return $s0;
B6:
namespace\f45(1697178499, 1);
namespace\__trap();
B5:
namespace\f48(1697178499, 57);
namespace\__trap();
}
}

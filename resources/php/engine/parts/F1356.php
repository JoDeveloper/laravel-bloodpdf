<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1356 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = (namespace\__loadI32($l0 + 4992));
$t1 = namespace\__loadI32($l0 + 4792);
$l7 = ($l6 + $t1) & 0xFFFFFFFF;
if ((($l7 < $l6))) { goto B6; }
$l6 = ($l5 + 288) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l5 + 280, $l8);
namespace\__storeI64($l5 + 272, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l5 + 264, (namespace\__loadI64($l4)));
if ((($l8 > 0))) { goto B22; }
if ((($l8 !== -5764607523034234880))) { goto B21; }
B22:
namespace\f115(($l5 + 264) & 0xFFFFFFFF);
B21:
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l0 + 4560)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l0 + 4552)));
namespace\__storeI64($l6, (namespace\__loadI64($l0 + 4544)));
F1218::run($l6);
namespace\__storeI328($l0 + 5011, 0);
namespace\__storeI328($l0 + 5006, 0);
namespace\__storeI32($l5 + 320, $l3);
namespace\__storeI32($l5 + 316, $l2);
namespace\__storeI32($l5 + 312, $l7);
namespace\__storeI64($l5 + 324, (namespace\__loadI64($l0 + 4924)));
F578::run(($l5 + 152) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4);
if (((namespace\__loadI328U($l0 + 5011)))) { goto B47; }
if (((((namespace\__loadI328U($l0 + 5006)) & 1) === 0))) { goto B46; }
B47:
$t16 = namespace\f69(($l0 + 4808) & 0xFFFFFFFF, 72, 3394356999);
namespace\__copy($__bloodpdfEngineM, $t16, ($l5 + 264) & 0xFFFFFFFF, 72);
goto B45;
B46:
F2380::run(($l5 + 264) & 0xFFFFFFFF);
B45:
$t17 = namespace\__loadI64($l0 + 736);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t17 ^ \PHP_INT_MIN)))) { goto B5; }
$l4 = ($l5 + 120) & 0xFFFFFFFF;
$l3 = ((namespace\__loadI32($l0 + 728)) + ((($l3 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l3 + 2616)));
namespace\__storeI64($l4, (namespace\__loadI64($l3 + 2600)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l3 + 2608)));
$l8 = (namespace\__loadI64($l5 + 136));
if ((($l8 > 0))) { goto B74; }
if ((($l8 !== -5764607523034234880))) { goto B73; }
B74:
namespace\f115($l4);
B73:
namespace\__storeI32($l5 + 144, $l7);
namespace\__copy($__bloodpdfEngineM, ($l5 + 8) & 0xFFFFFFFF, ($l5 + 152) & 0xFFFFFFFF, 112);
$t26 = namespace\f69(($l0 + 4784) & 0xFFFFFFFF, 144, 3394356999);
namespace\__copy($__bloodpdfEngineM, $t26, ($l5 + 8) & 0xFFFFFFFF, 144);
$__bloodpdfEngineG0 = ($l5 + 336) & 0xFFFFFFFF;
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

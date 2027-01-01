<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2545 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l3 = $l3 & 1;
if ((($l3 === 0))) { goto B10; }
$l4 = ((namespace\__loadI32($l0 + 544)) + 1) & 0xFFFFFFFF;
if ((($l4 === 0))) { goto B9; }
namespace\__storeI32($l0 + 544, $l4);
$t3 = namespace\__loadI64($l0 + 400);
if ((!namespace\__ltu64(($l2 & 65535), $t3))) { goto B8; }
if (((((F300::run(((namespace\__loadI32($l0 + 392)) + (namespace\__mul32(($l2 & 65535), 24))) & 0xFFFFFFFF, 1248816)) & 1) === 0))) { goto B4; }
$l4 = ((namespace\__loadI32($l0 + 548)) + 1) & 0xFFFFFFFF;
if ((($l4 === 0))) { goto B7; }
namespace\__storeI32($l0 + 548, $l4);
goto B4;
B10:
$l4 = $l2 & 65535;
if (($addr = $l0 + 580) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t10 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if ((($l4 === $t10))) { goto B5; }
if (($addr = $l0 + 582) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t12 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if ((($l4 !== $t12))) { goto B4; }
$l4 = ((namespace\__loadI32($l0 + 556)) + 1) & 0xFFFFFFFF;
if ((($l4 === 0))) { goto B6; }
namespace\__storeI32($l0 + 556, $l4);
goto B4;
B9:
namespace\f45(1698005900, 7);
namespace\__trap();
B8:
namespace\f48(1698005900, 13);
namespace\__trap();
B7:
namespace\f45(1698005900, 22);
namespace\__trap();
B6:
namespace\f45(1698005900, 47);
namespace\__trap();
B5:
$l4 = ((namespace\__loadI32($l0 + 552)) + 1) & 0xFFFFFFFF;
if ((($l4 === 0))) { goto B3; }
namespace\__storeI32($l0 + 552, $l4);
B4:
if (($addr = $l0 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((((127 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B68; }
namespace\__storeI32((namespace\f74(($l0 + 440) & 0xFFFFFFFF, 4, 3396011801)), $l1);
goto B67;
B68:
$l0 = (namespace\f74(($l0 + 464) & 0xFFFFFFFF, 4, 3396011801));
namespace\__storeI328($l0 + 2, $l3);
namespace\__storeI3216($l0, $l2);
B67:
$s0 = (int)((($l5 ^ \PHP_INT_MIN) < (128 ^ \PHP_INT_MIN)));
return $s0;
B3:
namespace\f45(1698005900, 35);
namespace\__trap();
}
}

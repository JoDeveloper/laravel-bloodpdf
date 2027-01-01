<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F800 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (($addr = $l1 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) === 3))) { goto B8; }
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B7; }
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64((($l5 + 1320) & 0xFFFFFFFF)));
$t7 = namespace\__loadI64((($l5 + 1312) & 0xFFFFFFFF));
if (((((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t7) === 0))) { goto B8; }
$l6 = (namespace\__loadI64($l0 + 2624));
$l1 = (namespace\__loadI32($l1 + 92));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B6; }
$l5 = (namespace\__loadI32($l0 + 2616));
if (((namespace\__loadI328U((((($l5 + ((($l1 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 312) & 0xFFFFFFFF))))) { goto B8; }
if ((((namespace\__loadI64($l0 + 2632)) !== 0))) { goto B39; }
namespace\__store24($l4 + 8, 0, $l6, $l5);
namespace\f148(($l4 + 8) & 0xFFFFFFFF, $l6, $l6, 3798015147);
$l5 = (namespace\__loadI32($l4 + 8));
$l6 = (namespace\__loadI64($l4 + 16));
namespace\__store24($l0 + 2616, (namespace\__loadI64($l4 + 24)), $l6, $l5);
B39:
$l1 = ($l5 + ((($l1 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeF64((($l1 + 328) & 0xFFFFFFFF), $l3);
namespace\__storeI32((($l1 + 320) & 0xFFFFFFFF), $l2);
namespace\__storeI328((($l1 + 312) & 0xFFFFFFFF), 1);
B8:
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
B7:
namespace\f48(1899007573, 8);
namespace\__trap();
B6:
namespace\f48(1899007573, 17);
namespace\__trap();
}
}

<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F501 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
if (($addr = $l0 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l4 >= 64))) { goto B3; }
$l3 = ($l4 + $l3) & 0xFFFFFFFF;
namespace\__storeI32($l0 + 8, $l3);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]) | ($l2 << ($l4 & 63));
namespace\__storeI64($l0, $l5);
if ((($l3 < 32))) { goto B15; }
namespace\__storeI648((namespace\f69($l1, 1, 2070262957)), $l5);
namespace\__storeI648((namespace\f69($l1, 1, 2070262957)), (($l5 >> 8) & 72057594037927935));
namespace\__storeI648((namespace\f69($l1, 1, 2070262957)), (($l5 >> 16) & 281474976710655));
$l4 = (namespace\f69($l1, 1, 2070262957));
namespace\__storeI32($l0 + 8, ($l3 + 4294967264) & 0xFFFFFFFF);
namespace\__storeI64($l0, (($l5 >> 32) & 4294967295));
namespace\__storeI648($l4, (($l5 >> 24) & 1099511627775));
B15:
return;
B3:
F47::run(1035131478, 7);
namespace\__trap();
}
}

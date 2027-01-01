<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2453 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__zero24($l3 + 40);
F936::run(($l3 + 24) & 0xFFFFFFFF, $l1, $l2, 1);
if ((((namespace\__loadI648U($l3 + 24)) === 0))) { goto B8; }
namespace\f134(($l3 + 40) & 0xFFFFFFFF, $l2 | 2147483648);
B8:
if ((($l2 === 4294967295))) { goto B14; }
F2455::run($l1, $l2, ($l3 + 40) & 0xFFFFFFFF, 0);
F936::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l2, 0);
if ((((namespace\__loadI648U($l3 + 8)) === 0))) { goto B14; }
namespace\f134(($l3 + 40) & 0xFFFFFFFF, $l2 | 3221225472);
B14:
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0 + 16, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0 + 8, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
}
}

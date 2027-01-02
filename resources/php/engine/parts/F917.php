<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F917 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F597::run($l3, ($l1 + 1624) & 0xFFFFFFFF, $l2);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI64($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
}
}

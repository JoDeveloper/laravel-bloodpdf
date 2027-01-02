<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F4 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = $l0 >> (4 & 31);
$l2 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
if (($addr = $l2 + 1295244) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l0 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]) & (namespace\__rotl32(4294967294, ($l0 & 15)));
namespace\__storeI32($l2 + 1295244, $l0);
if (($l0)) { goto B7; }
$t2 = namespace\__loadI32(0 + 1295344);
namespace\__storeI32(0 + 1295344, $t2 & (namespace\__rotl32(4294967294, $l1)));
B7:
}
}

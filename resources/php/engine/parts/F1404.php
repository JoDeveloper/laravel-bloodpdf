<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1404 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
if (($addr = $l0 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
$t1 = F74::run(($l0 + 72) & 0xFFFFFFFF, 6, 1186984719);
$l3 = $t1;
__storeI328($l3 + 4, 0);
__storeI32($l3, 4294967295);
$t2 = F74::run(($l0 + 96) & 0xFFFFFFFF, 4, 1186984719);
__storeI32($t2, $l1);
return $l2;
}
}

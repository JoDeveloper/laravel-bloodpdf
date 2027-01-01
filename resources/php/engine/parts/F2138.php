<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2138 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F831::run(($l2 + 8) & 0xFFFFFFFF, $l1);
$l3 = 0;
$l4 = 0;
do {
$t0 = __loadI328U($l2 + 8);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadF64($l2 + 16);
$l5 = $t2;
$t3 = __loadI328U($l2 + 24);
$t4 = F375::run(($t3 & 1) ? (__fdiv($l5, (100.0))) : $l5, 0.0, 1.0);
$l4 = \unpack('q', \pack('e', $t4))[1];
$l3 = 1;
} while (false);
__storeI64($l0 + 8, $l4);
__storeI64($l0, $l3);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}

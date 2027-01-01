<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2427 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F511::run($l4, $l0, $l1);
do {
$t0 = __loadI64($l4);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI64($l4 + 8);
$t3 = F152::run($l2, \unpack('e', \pack('q', $t2))[1]);
$l3 = $t3;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
return $l3;
}
}

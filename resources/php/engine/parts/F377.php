<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F377 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0.0;
do {
$t0 = __loadI64($l0 + 4760);
$t1 = __loadI32($l0 + 5168);
$l1 = $t1;
$t2 = __ltu64($l1, $t0);
if ($t2) { break 1; }
F41::run(1971653516, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t3 = __loadI32($l0 + 4752);
$l1 = ($t3 + (__mul32($l1, 896))) & 0xFFFFFFFF;
$t4 = __loadF64($l1 + 840);
$t5 = __loadF64($l1 + 872);
$t6 = __loadF64($l0 + 5120);
$t7 = __loadF64($l0 + 5128);
$l2 = (($t4 - $t5) - $t6) - $t7;
return (($l2 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l2))[1]) & 9223372036854775807))) ? (0.0) : $l2) : (0.0);
}
}

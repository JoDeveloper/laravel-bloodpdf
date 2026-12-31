<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F767 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0.0;
do {
$t0 = __loadI64($l1 + 136);
$t1 = __loadI32($l0 + 88);
$l2 = $t1;
$t2 = __ltu64($l2, $t0);
if ($t2) { break 1; }
F41::run(707554122, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t3 = __loadF64($l0 + 24);
$t4 = __loadI32($l1 + 128);
$l1 = ($t4 + (__mul32($l2, 96))) & 0xFFFFFFFF;
$t5 = __loadF64($l1);
$l3 = $t5;
$t6 = __loadF64($l1 + 16);
$t7 = $t3 + ((($l3 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l3))[1]) & 9223372036854775807))) ? (0.0) : $l3) : (0.0));
$l3 = $t6;
return $t7 + ((($l3 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l3))[1]) & 9223372036854775807))) ? (0.0) : $l3) : (0.0));
}
}

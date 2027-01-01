<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1044 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = (($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) > __s32(4294967295));
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
$t1 = ($l1 < 256);
if ($t1) { break 1; }
F48::run(1256889152, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = __loadI64((($l0 + (($l1 >> (3 & 31)) & 536870904)) & 0xFFFFFFFF));
return (((__shru64($t2, $l1)) & 0xFFFFFFFF)) & 1;
}
}

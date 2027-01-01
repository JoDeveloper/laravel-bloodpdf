<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2557 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
do {
$t0 = __loadI64(0 + 1297120);
$l1 = $t0;
$t1 = ($l1 !== -1);
if ($t1) { break 1; }
F24::run(11, $l0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64(0 + 1297120, (\is_int($v64 = $l1 + 1) ? $v64 : __add64($l1, 1)));
}
}

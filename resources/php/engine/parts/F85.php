<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F85 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
do {
$t0 = __loadI64($l0 + 24);
$l2 = $t0;
$l1 = __add64($l2, $l1);
$t1 = __ltu64($l1, $l2);
if ($t1) { break 1; }
do {
$t2 = __loadI64($l0 + 8);
$t3 = !__ltu64($t2, $l1);
if ($t3) { break 1; }
F2164::run($l0, $l1);
} while (false);
return;
} while (false);
F38::run(2017694874, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}

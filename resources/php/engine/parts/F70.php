<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F70 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$t0 = __loadI64($l0 + 32);
$l1 = $t0;
$l2 = 14;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = !__ltu64((__add64($l2, -14)), $l1);
if ($t1) { break 2; }
$t2 = ($l2 === 4294967295);
if ($t2) { break 3; }
$l2 = __add64($l2, 1);
continue 1;
}
} while (false);
$s0 = ($l2 & 0xFFFFFFFF);
return $s0;
} while (false);
F45::run(671023643, 11);
throw new \RuntimeException('wasm trap: unreachable');
}
}

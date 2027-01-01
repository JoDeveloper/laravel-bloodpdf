<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2584 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = __ltu64($l3, $l2);
if ($t0) { break 1; }
$t1 = __ltu64($l1, $l3);
if ($t1) { break 1; }
$l0 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = $l4 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t2 = ($l3 === $l2);
if ($t2) { break 1; }
$t3 = __loadI328U($l0);
$t4 = ($t3 !== $l4);
if ($t4) { break 2; }
$l3 = $l2;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l2 = __add64($l2, 1);
continue 1;
}
} while (false);
F49::run(2135471510);
throw new \RuntimeException('wasm trap: unreachable');
}
}

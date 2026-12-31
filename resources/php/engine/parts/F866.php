<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F866 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l4 = (__ltu64($l1, $l2)) ? $l2 : $l1;
$l1 = (__ltu64($l2, $l3)) ? $l3 : $l2;
$l0 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t0 = ($l1 === $l2);
if ($t0) { break 1; }
$t1 = ($l4 === $l2);
if ($t1) { break 2; }
$t2 = __loadI328U($l0);
$t3 = ($t2 === 0);
if ($t3) { break 3; }
$l1 = $l2;
} while (false);
$s0 = $l1;
return $s0;
} while (false);
F41::run(1240266388, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l2 = __add64($l2, 1);
continue 1;
}
return $s0;
}
}

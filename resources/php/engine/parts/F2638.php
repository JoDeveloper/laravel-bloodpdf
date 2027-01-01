<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2638 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l5 = 0;
do {
$t0 = __ltu64($l1, $l4);
if ($t0) { break 1; }
do {
$l5 = __sub64($l1, $l4);
$t1 = __ltu64($l5, $l3);
if ($t1) { break 1; }
$t2 = F2577::run(($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l5, $l2, $l3);
$l3 = $t2;
$l1 = (__ltu64($l3, $l5)) ? (__add64($l3, $l4)) : $l1;
} while (false);
$s0 = $l1;
return $s0;
} while (false);
F49::run(1848859256);
throw new \RuntimeException('wasm trap: unreachable');
}
}

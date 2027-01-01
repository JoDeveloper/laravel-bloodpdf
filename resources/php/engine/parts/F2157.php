<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2157 {
public static function run($l0, $l1, $l2) {
do {
$t0 = ($l1 !== 223);
if ($t0) { break 1; }
F99::run($l0, 83);
F99::run($l0, 83);
return;
} while (false);
do {
$t1 = (($l2 & 1) === 0);
if ($t1) { break 1; }
$t2 = ($l1 !== 105);
if ($t2) { break 1; }
F1030::run($l0, 304);
return;
} while (false);
$t3 = F1032::run($l1);
$l2 = $t3;
do {
do {
$t4 = ($l1 < 128);
if ($t4) { break 1; }
$t5 = ($l2 === $l1);
if ($t5) { break 2; }
} while (false);
F1030::run($l0, $l2);
return;
} while (false);
do {
do {
$t6 = F2158::run($l1, 1);
$l1 = $t6;
$t7 = ($l1 > 1114111);
if ($t7) { break 1; }
$t8 = ((($l1 + 4294909952) & 0xFFFFFFFF) < 4294965248);
if ($t8) { break 2; }
} while (false);
F51::run(1707986656, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1030::run($l0, $l1);
}
}

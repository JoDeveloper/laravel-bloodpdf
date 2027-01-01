<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2402 {
public static function run($l0) {
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$t0 = ($l0 > 3);
if ($t0) { break 1; }
$s0 = $l0;
return $s0;
} while (false);
do {
$l1 = (int)(($l0 > 255));
$l2 = ($l1) ? ($l0 >> (8 & 31)) : $l0;
$l3 = (int)(($l2 > 15));
$l2 = ($l3) ? ($l2 >> (4 & 31)) : $l2;
$l4 = (int)(($l2 > 3));
$t1 = (($l4) ? ($l2 >> (2 & 31)) : $l2) >> (1 & 31);
$l2 = ($l1) ? 8 : 0;
$l2 = ($l3) ? ($l2 | 4) : $l2;
$l2 = $t1 | (($l4) ? ($l2 | 2) : $l2);
$l1 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t2 = ($l1 > $l2);
if ($t2) { break 1; }
$s0 = ($l1 << (32 & 63)) | (((($l0 >> ($l1 & 31)) & 1) | (($l2 << (1 & 31)) & 0xFFFFFFFF)));
return $s0;
} while (false);
F45::run(1042107446, 74);
throw new \RuntimeException('wasm trap: unreachable');
}
}

<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1257 {
public static function run($l0, $l1, $l2) {
$l3 = 0;
$l4 = 0;
do {
$l3 = (\is_int($v64 = $l2 - $l1) ? $v64 : __sub64($l2, $l1));
$t0 = (($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$l4 = 0;
do {
$l3 = (\is_int($v64 = $l3 + -5) ? $v64 : __add64($l3, -5));
$t1 = ((13 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
do {
do {
do {
do {
do {
do {
do {
$t2 = ($l3 & 0xFFFFFFFF);
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 8; } elseif ($t2 === 2) { break 8; } elseif ($t2 === 3) { break 3; } elseif ($t2 === 4) { break 4; } elseif ($t2 === 5) { break 5; } elseif ($t2 === 6) { break 8; } elseif ($t2 === 7) { break 6; } elseif ($t2 === 8) { break 1; } elseif ($t2 === 9) { break 8; } elseif ($t2 === 10) { break 8; } elseif ($t2 === 11) { break 8; } elseif ($t2 === 12) { break 8; } elseif ($t2 === 13) { break 7; } else { break 2; }
} while (false);
do {
$t3 = F1258::run($l0, $l1, $l2, 1220504);
$t4 = $t3 & 1;
if ($t4) { break 1; }
$t5 = F1258::run($l0, $l1, $l2, 1220552);
$t6 = (($t5 & 1) === 0);
if ($t6) { break 8; }
} while (false);
$s0 = 3;
return $s0;
} while (false);
$t7 = F1258::run($l0, $l1, $l2, 1220288);
$s0 = ($t7 & 1) ? 2 : 0;
return $s0;
} while (false);
$t8 = F1258::run($l0, $l1, $l2, 1220480);
$s0 = ($t8 & 1) ? 2 : 0;
return $s0;
} while (false);
$l4 = 1;
$t9 = F1258::run($l0, $l1, $l2, 1220312);
$t10 = $t9 & 1;
if ($t10) { break 4; }
$t11 = F1258::run($l0, $l1, $l2, 1220696);
$s0 = ($t11 & 1) ? 3 : 0;
return $s0;
} while (false);
$t12 = F1258::run($l0, $l1, $l2, 1220360);
$s0 = ($t12 & 1) ? 3 : 0;
return $s0;
} while (false);
$t13 = F1258::run($l0, $l1, $l2, 1220624);
$s0 = $t13 & 1;
return $s0;
} while (false);
$t14 = F1258::run($l0, $l1, $l2, 1220384);
$l4 = ($t14 & 1) ? 3 : 0;
} while (false);
$s0 = $l4;
return $s0;
} while (false);
F45::run(1496789287, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}

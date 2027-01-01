<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F902 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
$l6 = 0;
$l7 = 0;
do {
do {
$t0 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l1))[1]) & 9223372036854775807));
if ($t0) { break 1; }
$t1 = ((int)(($l1 <= (0.0)))) & ($l5 ^ 1);
if ($t1) { break 1; }
$t2 = ((\abs($l1)) == (INF));
if ($t2) { break 1; }
$l1 = ($l1 * $l2) + ((($l1 < (0.0))) ? (-0.5) : (0.5));
$l5 = (int)(($l1 < (0.0)));
$l6 = __sat_u64((($l5) ? (-$l1) : $l1));
$t3 = ($l6 === 0);
if ($t3) { break 1; }
do {
$t4 = ($l5 === 0);
if ($t4) { break 1; }
F99::run($l0, 45);
} while (false);
$l7 = __divu64($l6, $l3);
F726::run($l0, $l7);
$l3 = __sub64($l6, ((\is_int($v64 = $l7 * $l3) ? $v64 : __mul64($l7, $l3))));
$t5 = ($l3 === 0);
if ($t5) { break 2; }
F99::run($l0, 46);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l4 === 0);
if ($t6) { break 3; }
$t7 = ($l3 === 0);
if ($t7) { break 3; }
do {
$l6 = __divu64($l3, $l4);
$l7 = (\is_int($v64 = $l6 + 48) ? $v64 : __add64($l6, 48));
$t8 = !(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
F45::run(23699892, 104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F99::run($l0, ($l7 & 0xFFFFFFFF));
$l3 = __sub64($l3, ((\is_int($v64 = $l6 * $l4) ? $v64 : __mul64($l6, $l4))));
$l4 = __divu64($l4, 10);
continue 1;
}
} while (false);
F99::run($l0, 48);
} while (false);
}
}

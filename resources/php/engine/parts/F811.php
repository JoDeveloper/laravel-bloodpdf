<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F811 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l5 = 0;
do {
do {
$l1 = $l1 & 9223372036854775807;
$t0 = ($l1 !== 0);
if ($t0) { break 1; }
$l5 = 1;
break 2;
} while (false);
$l5 = 0;
$t1 = (($l3 & 1) === 0);
if ($t1) { break 1; }
$t2 = __ltu64($l4, 16);
if ($t2) { break 1; }
$l4 = $l0 << (3 & 63);
$l1 = __sub64($l4, (__add64((__shru64($l4, ((__ltu64(32767, $l0)) ? 3 : 2))), $l1)));
$s0 = ((int)(__ltu64($l2, $l1))) & ((int)(!__ltu64((__sub64($l1, $l2)), $l0)));
return $s0;
} while (false);
return $l5;
}
}

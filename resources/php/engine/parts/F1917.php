<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1917 {
public static function run($l0, $l1) {
$l2 = 0.0;
$l2 = 0.0;
do {
$t0 = ($l0 <= (0.0));
if ($t0) { break 1; }
$l2 = 0.0;
$l0 = $l0 + $l1;
$t1 = ($l0 < (0.0));
if ($t1) { break 1; }
$t2 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l0))[1]) & 9223372036854775807));
if ($t2) { break 1; }
$l2 = (($l0 > (0.0))) ? $l0 : (0.0);
} while (false);
return $l2;
}
}

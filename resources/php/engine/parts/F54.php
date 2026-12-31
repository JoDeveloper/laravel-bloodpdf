<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F54 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0;
do {
do {
$l2 = \unpack('q', \pack('e', $l0))[1];
$t0 = !__ltu64(($l2 & 9223372036854775807), 9218868437227405313);
if ($t0) { break 1; }
$t1 = ($l0 < $l1);
if ($t1) { break 2; }
$l3 = \unpack('q', \pack('e', $l1))[1];
$t2 = __ltu64(9218868437227405312, ($l3 & 9223372036854775807));
if ($t2) { break 2; }
$l1 = (($l1 < $l0)) ? $l1 : (\unpack('e', \pack('q', ($l3 | $l2)))[1]);
} while (false);
$s0 = $l1;
return $s0;
} while (false);
return $l0;
}
}

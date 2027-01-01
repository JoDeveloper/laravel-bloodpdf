<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1476 {
public static function run($l0, $l1, $l2, $l3) {
$l4 = 0.0;
$l4 = $l2;
do {
$t0 = ($l2 < $l3);
if ($t0) { break 1; }
$l4 = $l2;
$t1 = ($l3 != $l3);
if ($t1) { break 1; }
$l4 = $l3;
$t2 = ($l2 != $l3);
if ($t2) { break 1; }
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l2))[1]))))[1];
} while (false);
$t3 = F911::run(__fdiv($l0, $l2), __fdiv($l1, $l3));
return ($t3 + (-1.0)) * $l4;
}
}

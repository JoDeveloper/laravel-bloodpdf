<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F582 {
public static function run($l0, $l1) {
do {
do {
do {
do {
do {
$t0 = (((int)(($l0 >= (0.0)))) === 0);
if ($t0) { break 1; }
$t1 = ($l1 >= (0.0));
if ($t1) { break 2; }
} while (false);
do {
$t2 = (((int)(($l0 <= (0.0)))) === 0);
if ($t2) { break 1; }
$t3 = ($l1 <= (0.0));
if ($t3) { break 3; }
} while (false);
$s0 = $l0 + $l1;
return $s0;
} while (false);
$t4 = ($l0 > $l1);
if ($t4) { break 2; }
$t5 = ($l0 != $l1);
if ($t5) { break 3; }
$s0 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l1))[1]) & (\unpack('q', \pack('e', $l0))[1]))))[1];
return $s0;
} while (false);
$t6 = ($l0 < $l1);
if ($t6) { break 1; }
$t7 = ($l0 != $l1);
if ($t7) { break 2; }
$l0 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l1))[1]) | (\unpack('q', \pack('e', $l0))[1]))))[1];
} while (false);
$s0 = $l0;
return $s0;
} while (false);
return $l1;
}
}

<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1966 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
do {
$t0 = ($l1 > $l2);
if ($t0) { break 1; }
$t1 = ($l2 != $l2);
if ($t1) { break 1; }
do {
$t2 = ($l1 == $l2);
if ($t2) { break 1; }
$l1 = $l2;
break 2;
} while (false);
$l1 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l2))[1]) & (\unpack('q', \pack('e', $l1))[1]))))[1];
} while (false);
$l2 = $l4 - $l1;
do {
$l1 = $l0 + ($l5 * (0.5));
$t3 = ($l1 > $l3);
if ($t3) { break 1; }
$t4 = ($l3 != $l3);
if ($t4) { break 1; }
do {
$t5 = ($l1 == $l3);
if ($t5) { break 1; }
$l1 = $l3;
break 2;
} while (false);
$l1 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l1))[1]))))[1];
} while (false);
do {
$t6 = ($l2 < $l1);
if ($t6) { break 1; }
$t7 = ($l1 != $l1);
if ($t7) { break 1; }
do {
$t8 = ($l2 == $l1);
if ($t8) { break 1; }
$l2 = $l1;
break 2;
} while (false);
$l2 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l1))[1]) | (\unpack('q', \pack('e', $l2))[1]))))[1];
} while (false);
do {
$t9 = ($l0 > $l2);
if ($t9) { break 1; }
$t10 = ($l2 != $l2);
if ($t10) { break 1; }
do {
$t11 = ($l0 == $l2);
if ($t11) { break 1; }
$s0 = $l2;
return $s0;
} while (false);
$l0 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l2))[1]) & (\unpack('q', \pack('e', $l0))[1]))))[1];
} while (false);
return $l0;
}
}

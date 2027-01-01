<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1211 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = ($l1 > $l3);
if ($t0) { break 1; }
$t1 = ($l3 != $l3);
if ($t1) { break 1; }
do {
$t2 = ($l1 == $l3);
if ($t2) { break 1; }
$l1 = $l3;
break 2;
} while (false);
$l1 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l1))[1]))))[1];
} while (false);
do {
$t3 = ($l2 < $l4);
if ($t3) { break 1; }
$t4 = ($l4 != $l4);
if ($t4) { break 1; }
do {
$t5 = ($l2 == $l4);
if ($t5) { break 1; }
$l2 = $l4;
break 2;
} while (false);
$l2 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l2))[1]))))[1];
} while (false);
__storeF64($l0 + 8, $l2);
__storeF64($l0, $l1);
}
}

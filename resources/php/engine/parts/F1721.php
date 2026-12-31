<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1721 {
public static function run($l0) {
$l1 = 0;
$l1 = 1;
do {
$t0 = ((($l0 + 4294967231) & 0xFFFFFFFF) < 26);
if ($t0) { break 1; }
do {
$t1 = ($l0 === 215);
if ($t1) { break 1; }
$t2 = ((($l0 + 4294967104) & 0xFFFFFFFF) < 31);
if ($t2) { break 2; }
} while (false);
do {
$t3 = ($l0 === 930);
if ($t3) { break 1; }
$t4 = ((($l0 + 4294966383) & 0xFFFFFFFF) < 25);
if ($t4) { break 2; }
} while (false);
$l1 = (int)(((($l0 + 4294966256) & 0xFFFFFFFF) < 32));
} while (false);
return $l1;
}
}

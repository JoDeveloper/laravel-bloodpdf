<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2269 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
if (($addr = $l0 + 1888) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
F663::run($l1, $l2, $l3, ($l0 + 1304) & 0xFFFFFFFF, (($l5 === 0)) ? 1298688 : $l4, $l5);
} while (false);
}
}

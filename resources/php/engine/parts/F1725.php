<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1725 {
public static function run($l0) {
$l1 = 0;
$l1 = 1;
do {
$t0 = (((int)(($l0 < 48))) | ((((int)(((($l0 + 4294967238) & 0xFFFFFFFF) < 7))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(((($l0 + 4294967173) & 0xFFFFFFFF) < 4))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(((($l0 + 4294967205) & 0xFFFFFFFF) < 6))) << (2 & 31)) & 0xFFFFFFFF));
if ($t0) { break 1; }
$t1 = (($l0 & 4294967264) === 160);
if ($t1) { break 1; }
$l1 = (int)(((($l0 + 4294959104) & 0xFFFFFFFF) < 112));
} while (false);
return $l1;
}
}

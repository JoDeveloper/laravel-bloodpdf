<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F646 {
public static function run($l0, $l1) {
$l2 = 0;
do {
$l2 = $l1 & 65535;
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = ($l2 === 1000);
if ($t1) { break 1; }
$s0 = __s32((__divs32((__mul32((__s16_32($l0 & 65535)), 1000)), ($l1 & 65535))));
return $s0;
} while (false);
return __s16($l0 & 65535);
}
}

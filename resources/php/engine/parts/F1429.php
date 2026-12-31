<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1429 {
public static function run($l0) {
$l1 = 0;
$l1 = __sat_u64(((((($l0 > (1.0))) ? (1.0) : $l0) * (1000.0)) + (0.5)));
return (($l0 < (0.0))) ? 0 : ((((__ltu64($l1, 1000)) ? $l1 : 1000) & 0xFFFFFFFF));
}
}

<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2371 {
public static function run($l0, $l1) {
$l2 = 0;
$l2 = (__mul64(((__ltu64(16, $l1)) ? $l1 : 16), $l0)) << (2 & 63);
$l2 = (__ltu64(4096, $l2)) ? $l2 : 4096;
return (__ltu64(2048, $l0)) ? 131072 : ((__ltu64(256, $l1)) ? 131072 : ((((__ltu64($l2, 131072)) ? $l2 : 131072) & 0xFFFFFFFF)));
}
}

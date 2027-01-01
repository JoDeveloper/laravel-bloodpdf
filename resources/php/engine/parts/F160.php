<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F160 {
public static function run($l0) {
$l1 = 0;
$l1 = 0;
if ((($l0 <= 4351))) { goto B2; }
$l1 = 1;
if (((($l0 & 4294967280) === 12784))) { goto B2; }
if (((($l0 & 4294967040) === 12288))) { goto B2; }
if ((((($l0 + 4294947328) & 0xFFFFFFFF) < 20992))) { goto B2; }
if ((((($l0 + 4294953984) & 0xFFFFFFFF) < 6592))) { goto B2; }
if ((((($l0 + 4294903552) & 0xFFFFFFFF) < 512))) { goto B2; }
if ((($l0 < 4608))) { goto B2; }
if ((((($l0 + 4294923264) & 0xFFFFFFFF) < 11184))) { goto B2; }
$l1 = (int)(((($l0 + 4294902015) & 0xFFFFFFFF) < 159));
B2:
return $l1;
}
}

<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2443 {
public static function run($l0, $l1, $l2) {
$l2 = (int)((($l1 & 255) === ($l2 & 255)));
if (($l2)) { goto B0; }
if (((($l0 & 1) === 0))) { goto B0; }
$l2 = 2089983 >> (($l1 & 255) & 31);
B0:
return $l2;
}
}

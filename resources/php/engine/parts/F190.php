<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F190 {
public static function run($l0, $l1) {
if ((($l0 != $l0))) { goto B0; }
if ((($l1 == $l1))) { goto B3; }
$s0 = $l0;
return $s0;
B3:
$l1 = ((F530::run($l1, $l0)) & 255) ? $l0 : $l1;
B0:
return $l1;
}
}

<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F313 {
public static function run($l0) {
$l1 = (F389::run($l0, 1248288));
if (((($l1 & 255) !== 1))) { goto B1; }
$s0 = (((($l1 >> 32) & 4294967295)) & 0xFFFFFFFF);
return $s0;
B1:
$l1 = (F389::run($l0, 1248024));
if (((($l1 & 255) !== 1))) { goto B9; }
$s0 = (((($l1 >> 32) & 4294967295)) & 0xFFFFFFFF);
return $s0;
B9:
return (namespace\__loadI32($l0 + 272));
}
}

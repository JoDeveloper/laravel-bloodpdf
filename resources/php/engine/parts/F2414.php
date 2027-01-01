<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2414 {
public static function run($l0) {
$l1 = 0;
$l2 = 0;
if ((($l0 > 3))) { goto B2; }
$s0 = $l0;
return $s0;
B2:
$l1 = namespace\__clz32($l0);
$l2 = (30 - $l1) & 0xFFFFFFFF;
return ($l2 << (32 & 63)) | ((((($l0 >> ($l2 & 31)) & 1) | (($l1 << (1 & 31)) & 0xFFFFFFFF)) ^ 62));
}
}

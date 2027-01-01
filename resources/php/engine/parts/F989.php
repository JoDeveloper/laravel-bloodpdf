<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F989 {
public static function run($l0, $l1, $l2) {
$l3 = 4294967295;
if (((((F152::run($l0)) & 1) === 0))) { goto B3; }
if (((((namespace\__loadI328U($l2 + 3036)) & 6) === 2))) { goto B3; }
if (((((namespace\__loadI328U($l0 + 3035)) & 28) === 4))) { goto B10; }
if (((namespace\__loadI328U($l2 + 3087)))) { goto B3; }
$l2 = (((namespace\__loadI328U($l2 + 3035)) + 4294967293) & 0xFFFFFFFF) & 255;
if ((($l2 > 6))) { goto B10; }
if (((85 >> ($l2 & 31)) & 1)) { goto B3; }
B10:
if (((namespace\__loadI328U($l0 + 3059)))) { goto B2; }
if (((namespace\__loadI328U($l0 + 3060)))) { goto B2; }
$l3 = $l1;
if (((namespace\__loadI328U($l0 + 3061)))) { goto B3; }
$l3 = (namespace\__loadI32($l0 + 2988));
B3:
$s0 = $l3;
return $s0;
B2:
return $l1;
}
}

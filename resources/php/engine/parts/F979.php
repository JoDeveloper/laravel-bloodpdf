<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F979 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0;
$l2 = 0;
if ((($l0 === 0))) { goto B3; }
if ((($l1 === 0))) { goto B3; }
if ((!namespace\__ltu64(($l1 | $l0), 262144))) { goto B3; }
$l3 = ($l1 & 0xFFFFFFFF);
if ((!namespace\__ltu64($l0, ((namespace\__divu(262144, $l3)))))) { goto B3; }
$l2 = (int)(!namespace\__ltu64(((namespace\__divu(262144, (($l3 + 1) & 0xFFFFFFFF)))), $l0));
B3:
return $l2;
}
}

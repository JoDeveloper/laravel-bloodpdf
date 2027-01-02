<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1305 {
public static function run($l0, $l1) {
if (((($l1 & 65535) !== 65535))) { goto B1; }
$s0 = 0;
return $s0;
B1:
$t1 = namespace\__loadI64($l0 + 480);
if ((!namespace\__ltu64(($l1 & 65535), $t1))) { goto B7; }
$s0 = (namespace\__loadI3216U((((namespace\__loadI32($l0 + 472)) + ((($l1 & 65535) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
return $s0;
B7:
$t5 = namespace\__loadI3216U($l0 + 772);
if (((($l1 & 65535) >= $t5))) { goto B16; }
$s0 = (F252::run($l0, $l1));
return $s0;
B16:
return (namespace\__loadI3216U($l0 + 768)) >> (1 & 31);
}
}

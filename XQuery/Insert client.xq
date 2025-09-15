declare variable $id as xs:string external;
declare variable $name as xs:string external;
declare variable $uname as xs:string external;
declare variable $fee as xs:integer external;
declare variable $sexType as xs:string external;
declare variable $gmail as xs:string external;
declare variable $dni as xs:string external;
declare variable $date as xs:date external;
declare variable $activity as xs:string external;
insert node
  <user xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" id="{$id}" >
    <name>{$name}</name>
    <username>{$uname}</username>
    <client>
      <fee>{$fee}</fee>
      <Activity>{$activity}</Activity>
    </client>
    <date_of_birth>{$date}</date_of_birth>
    <sex>{$sexType}</sex>
    <gmail>{$gmail}</gmail>
    <dni>{$dni}</dni>
  </user>
  as last into doc("XML Challenge.xml")/users
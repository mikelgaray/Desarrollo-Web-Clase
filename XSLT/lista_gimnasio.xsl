<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">

<xsl:output method="html" encoding="UTF-8" indent="yes"/>

<xsl:template match="/">
  <html>
  <head>
    <title>Lista de Usuarios del Gimnasio</title>
    <style>
      table { border-collapse: collapse; width: 80%; margin: 20px auto; color: white;}
      th, td { border: 1px solid #555; padding: 8px; text-align: left; }
      th { background-color: #333; }
      tr:nth-child(even) { background-color: #222; }
    </style>
  </head>
  <body>
    <h2 style="color: white; text-align: center;">Usuarios Registrados</h2>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Username</th>
          <th>Tipo</th>
          <th>DNI</th>
          <th>Email</th>
          <th>Fecha Nac.</th>
          <th>Sexo</th>
          <th>Cuota/Salario</th>
          <th>Actividad/Coach Asignado</th>
        </tr>
      </thead>
      <tbody>
        <xsl:apply-templates select="/gym/users/user"/>
      </tbody>
    </table>
  </body>
  </html>
</xsl:template>

<xsl:template match="user">
  <tr>
    <td><xsl:value-of select="@id"/></td>
    <td><xsl:value-of select="name"/></td>
    <td><xsl:value-of select="username"/></td>
    <td>
      <xsl:choose>
        <xsl:when test="client">Cliente</xsl:when>
        <xsl:when test="coach">Entrenador</xsl:when>
        <xsl:otherwise>N/A</xsl:otherwise>
      </xsl:choose>
    </td>
    <td><xsl:value-of select="dni"/></td>
    <td><xsl:value-of select="gmail"/></td>
    <td><xsl:value-of select="date_of_birth"/></td>
    <td><xsl:value-of select="sex"/></td>
    <td>
        <xsl:choose>
          <xsl:when test="client/fee"><xsl:value-of select="client/fee"/>€</xsl:when>
          <xsl:when test="coach/salary"><xsl:value-of select="coach/salary"/>€</xsl:when>
          <xsl:otherwise>N/A</xsl:otherwise>
        </xsl:choose>
    </td>
     <td>
        <xsl:choose>
          <xsl:when test="client/Activity"><xsl:value-of select="client/Activity"/></xsl:when>
          <xsl:when test="client/coach">ID Coach: <xsl:value-of select="client/coach"/></xsl:when>
          <xsl:when test="coach">N/A</xsl:when>
          <xsl:otherwise>N/A</xsl:otherwise>
        </xsl:choose>
    </td>
  </tr>
</xsl:template>

</xsl:stylesheet>
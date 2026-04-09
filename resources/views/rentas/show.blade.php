import React, { useEffect, useState } from 'react';
import {
  View,
  Text,
  ScrollView,
  StyleSheet,
  ImageBackground,
  ActivityIndicator,
} from 'react-native';
import { getRentas, getArticulos } from './src/services/api';

export default function App() {
  const [rentas, setRentas] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const fetchRentas = async () => {
      try {
        const rentasData = await getRentas();

        // Traemos artículos para cada renta
        const rentasConArticulos = await Promise.all(
          rentasData.map(async (renta) => {
            const articulos = await getArticulos(renta.id);
            return { ...renta, articulos };
          })
        );

        setRentas(rentasConArticulos);
      } catch (error) {
        console.error(error);
      } finally {
        setLoading(false);
      }
    };

    fetchRentas();
  }, []);

  if (loading) {
    return (
      <View style={styles.loadingContainer}>
        <ActivityIndicator size="large" color="#0000ff" />
        <Text>Cargando rentas...</Text>
      </View>
    );
  }

  return (
    <ImageBackground
      source={{ uri: 'https://www.eventosgrandia.com.mx/wp-content/uploads/2019/06/7IgVJL9F_img1.jpeg' }}
      style={styles.background}
      resizeMode="cover"
    >
      <ScrollView contentContainerStyle={styles.scrollContainer}>
        <Text style={styles.title}>Rentas</Text>

        {rentas.map((renta) => (
          <View key={renta.id} style={styles.rentaContainer}>
            <View style={styles.rentaHeader}>
              <Text style={[styles.rentaText, styles.headerText]}>Cliente: {renta.cliente}</Text>
              <Text style={[styles.rentaText, styles.headerText]}>Fecha: {renta.fecha}</Text>
              <Text style={[styles.rentaText, styles.headerText]}>Total: ${renta.total}</Text>
            </View>

            {/* Tabla de artículos */}
            <View style={styles.table}>
              {/* Encabezado */}
              <View style={[styles.tableRow, styles.tableHeader]}>
                <Text style={styles.tableCell}>Artículo</Text>
                <Text style={styles.tableCell}>Cantidad</Text>
                <Text style={styles.tableCell}>Precio</Text>
              </View>

              {/* Filas de artículos */}
              {renta.articulos.map((art, index) => (
                <View
                  key={index}
                  style={[
                    styles.tableRow,
                    index % 2 === 0 ? styles.rowEven : styles.rowOdd,
                  ]}
                >
                  <Text style={styles.tableCell}>{art.nombre}</Text>
                  <Text style={styles.tableCell}>{art.cantidad}</Text>
                  <Text style={styles.tableCell}>${art.precio}</Text>
                </View>
              ))}
            </View>
          </View>
        ))}
      </ScrollView>
    </ImageBackground>
  );
}

const styles = StyleSheet.create({
  background: {
    flex: 1,
  },
  scrollContainer: {
    padding: 20,
    paddingBottom: 40,
  },
  title: {
    fontSize: 28,
    fontWeight: 'bold',
    color: '#000',
    textAlign: 'center',
    marginBottom: 20,
    textShadowColor: '#fff',
    textShadowOffset: { width: 1, height: 1 },
    textShadowRadius: 2,
  },
  rentaContainer: {
    backgroundColor: 'rgba(230,230,230,0.95)',
    borderRadius: 10,
    marginBottom: 20,
    padding: 10,
    shadowColor: '#000',
    shadowOpacity: 0.1,
    shadowRadius: 5,
    elevation: 3,
  },
  rentaHeader: {
    marginBottom: 10,
  },
  rentaText: {
    fontSize: 16,
    marginBottom: 3,
  },
  headerText: {
    fontWeight: 'bold',
  },
  table: {
    borderWidth: 1,
    borderColor: '#ccc',
    borderRadius: 5,
    overflow: 'hidden',
  },
  tableRow: {
    flexDirection: 'row',
    paddingVertical: 8,
    paddingHorizontal: 5,
  },
  tableHeader: {
    backgroundColor: '#d9d9d9',
  },
  tableCell: {
    flex: 1,
    textAlign: 'center',
    fontSize: 15,
  },
  rowEven: {
    backgroundColor: '#f9f9f9',
  },
  rowOdd: {
    backgroundColor: '#ffffff',
  },
  loadingContainer: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
  },
});
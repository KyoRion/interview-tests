FROM node:20-slim

WORKDIR /app

COPY package*.json ./

RUN npm install

COPY . .

EXPOSE 5173

# We run in dev mode for this assignment
CMD ["npm", "run", "dev", "--", "--host"]
